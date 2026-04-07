<?php

namespace Nicotec\EventBundle\Emailing;

use Nicotec\EventBundle\Entity\Email;
use Nicotec\EventBundle\Entity\EmailType;
use Nicotec\EventBundle\Entity\External\NtEventClubTrait;
use Nicotec\EventBundle\Manager\EventManager;
use Nicotec\EventBundle\Util\ConfigEvent;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email as EmailMime;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;
use Twig\Environment;

/**
 * @deprecated
 */
class EmailSend
{
    const user_registration = 'user_registration';
    const user_password_reminder = 'user_password_reminder';
    const user_event_registration = 'user_event_registration';
    const user_event_to_cancel = 'user_event_to_cancel';
    const admin_registration_valid = 'admin_registration_valid';
    const admin_registration_proof = 'admin_registration_proof';
    const admin_registration_refuse = 'admin_registration_refuse';
    const admin_event_registration_valid = 'admin_event_registration_valid';
    const admin_event_registration_refuse = 'admin_event_registration_refuse';

    const DEFAULT_SLUGS = [
        self::user_registration,
        self::user_password_reminder,
        self::user_event_registration,
        self::user_event_to_cancel,
        self::admin_registration_valid,
        self::admin_registration_proof,
        self::admin_registration_refuse,
        self::admin_event_registration_valid,
        self::admin_event_registration_refuse,
    ];

    private $om;
    private $cec;
    private $twig;
    private $mailer;
    private $router;
    /**
     * @var Address
     */
    private $address;
    /**
     * @var string
     */
    private $language;

    public function __construct(EventManager $om, ConfigEvent $configEvent, Environment $twig, MailerInterface $mailer, RouterInterface $router)
    {
        $this->om = $om;
        $this->cec = $configEvent->getConfig();

        $twig->disableStrictVariables();
        $twig->disableDebug();
        $this->twig = $twig;

        $this->mailer = $mailer;
        $this->router = $router;
    }

    public function send(NtEventClubTrait $entity, string $slug, array $parameters = []): self
    {
        if (!in_array(NtEventClubTrait::class, class_uses($entity))) {
            throw new \Exception('Trait ' . NtEventClubTrait::class . ' not found in ' . get_class($entity));
        }

        if (!in_array($slug, self::DEFAULT_SLUGS)) {
            throw new \Exception('Slug "' . $slug . '" incorrect');
        }

        $parameters['user'] = $entity;

        $this->address = new Address($entity->getEmail(), $entity->getFirstname() . ' ' . $entity->getLastname());
        $this->language = in_array($entity->getLanguage(), $this->cec->getLanguagesAvailable()) ? $entity->getLanguage() : $this->cec->getLanguageDefault();

        $emailSend = $this->om->getRepository(Email::class)->findOneBy([
            'emailType' => $this->om->getRepository(EmailType::class)->findOneBy(['slug' => $slug]),
            'language'  => $this->language,
        ]);

        $parameters['urlChangePassword'] = $this->router->generate($this->cec->getPathChangePassword(), [
            '_locale' => $this->language,
            'code'    => $entity->clubPwChange(),
        ], UrlGeneratorInterface::ABSOLUTE_URL);

        $email = new EmailMime();

        if ($emailSend->getTextPlain()) {
            $email->text($this->twig->createTemplate($emailSend->getTextPlain())->render($parameters));
        }

        if ($emailSend->getWysiwygHtml()) {
            $email->html($this->twig->createTemplate($emailSend->getWysiwygHtml())->render($parameters));
        }

        if ($this->cec->getAddressAlertCopy()) {
            $emailCopy = (clone $email)
                ->to()
                ->subject($this->cec->getPrefixTitleCopy() . ' ' . $email->getSubject());

            $this->mailer->send($emailCopy);
        }

        $email->from($this->cec->getAddressFrom());
        $email->to($this->address);

        if ($this->cec->getAddressReplyTo()) {
            $email->replyTo($this->cec->getAddressReplyTo());
        }

        if ($this->cec->getPriority()) {
            $email->priority($this->cec->getPriority());
        }

        die($email->getHtmlBody());

        $this->mailer->send($email);
    }
}
