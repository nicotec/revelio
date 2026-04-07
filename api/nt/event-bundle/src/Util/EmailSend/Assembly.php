<?php

namespace Nicotec\EventBundle\Util\EmailSend;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\Email;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\EventLang;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Util\CalendarLinkGenerator;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email as EmailMime;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Twig\Environment;

class Assembly
{
    const REMINDER_REQUEST_URL = 'urlReminder';

    private bool $isEmailToAdmin = false;
    private ?UserClub $userClub;
    private bool $isPasswordReminder = false;
    private bool $isCalendarLink = false;
    private ?Event $event = null;

    public function __construct(private EntityManagerInterface   $em,
                                private RequestStack             $requestStack,
                                private MailerInterface          $mailer,
                                private RouterInterface          $router,
                                private KernelInterface          $kernel,
                                private Environment              $twig,
                                private EventDispatcherInterface $eventDispatcher,
                                private string                   $emailType,
                                private string                   $ntEventEmailDevSend,
                                private string                   $ntEventListenerSend,
                                private string                   $ntEventListenerMailbox,
    )
    {
    }

    public function addUserClub(UserClub $userClub): self
    {
        $this->userClub = $userClub;

        return $this;
    }

    public function addIsEmailToAdmin(): self
    {
        $this->isEmailToAdmin = true;

        return $this;
    }

    public function addPasswordReminder(UserClub $userClub): self
    {
        $this->userClub = $userClub;
        $this->isPasswordReminder = true;

        return $this;
    }

    public function addCalendarLink(): self
    {
        $this->isCalendarLink = true;

        return $this;
    }

    public function addEvent(Event $event): self
    {
        $this->event = $event;

        return $this;
    }

    private function getConfig(): Config
    {
        return $this->em->getRepository(Config::class)->findOneBy([]);
    }

    private function getLinkReminderPassword(UserClub $userClub): string
    {
        $request = $this->requestStack->getCurrentRequest();
        if ($rru = $request->get(self::REMINDER_REQUEST_URL)) {
            $url = $rru;
        } else {
            $pcp = $this->getConfig()->getPathChangePassword();

            //update getPasswordReminderCode
            $userClub->generatePasswordReminder();
            $this->em->flush();

            $passwordReminderCode = $userClub->getPasswordReminderCode();

            if (str_starts_with($pcp, 'http')) {
                $url = str_replace('{key}', $passwordReminderCode, $pcp);
            } else {
                try {
                    $url = $this->router->generate($pcp, [
                        '_locale' => $userClub->getLanguage(),
                        'key' => $passwordReminderCode,
                    ], UrlGeneratorInterface::ABSOLUTE_URL);
                } catch (RouteNotFoundException $e) {
                    /** @todo */
                    $url = '*error_link_password_event* / ' . $e->getMessage();
                }
            }
        }


        return $url;
    }

    public function execute(array $params = []): Distribution
    {
        $language = false;
        $config = $this->getConfig();
        $emailMime = new EmailMime();

        $emailMime->from(new Address($config->getAddressFrom(), trim($config->getAddressFromName())));

        if ($this->userClub) {
            $email = $this->kernel->isDebug() ? $this->ntEventEmailDevSend : $this->userClub->getEmail();

            $emailMime->to(new Address($email, trim($this->userClub->getFirstname() . ' ' . $this->userClub->getLastname())));

            $data = (new Serializer([new ObjectNormalizer()]))->normalize($this->userClub, null, [
                AbstractNormalizer::IGNORED_ATTRIBUTES => [
                    'password',
                    'passwordPlain',
                    'event',
                    'userClub',
                    'inscription'
                ],
            ]);

            $params = array_merge($params, $data);

            $language = $this->userClub->getLanguage();
        }

        if ($this->isEmailToAdmin) {
            $emailMime->to($config->getAddressAdmin());
        }

        if ($this->isPasswordReminder) {
            $params['linkReminderPassword'] = $this->getLinkReminderPassword($this->userClub);
        }

        if ($this->isCalendarLink && $this->event) {
            $clg = new CalendarLinkGenerator();
            $params['linkCalendarGoogle'] = $clg->urlGoogle($this->userClub, $this->event);
        }

        /** @var Email $email */
        $email = $this->em->getRepository(Email::class)->getEmailBy($this->emailType, $language);
        $params['language'] = $email->getLanguage();

        if ($this->event) {
            $eventData = (new Serializer([new ObjectNormalizer()]))->normalize($this->event);

            $eventLang = $this->em->getRepository(EventLang::class)->getEventLangBy($this->event, $language);

            $params['event'] = array_merge($eventData, $eventLang);
        }

        if ($config->getAddressReplyTo()) {
            $emailMime->replyTo($config->getAddressReplyTo());
        }

        if ($config->getAddressReplyTo()) {
            $emailMime->replyTo($config->getAddressReplyTo());
        }

        $emailMime
            ->subject($email->getSubject() ? $this->twig->createTemplate($email->getSubject())->render($params) : null)
            ->html($email->getWysiwygHtml() ? $this->twig->createTemplate($email->getWysiwygHtml())->render($params) : null)
            ->text($email->getTextPlain() ? $this->twig->createTemplate($email->getTextPlain())->render($params) : null);

//        var_dump($params);
//        die;

        return new Distribution(
            $this->em,
            $this->mailer,
            $this->userClub,
            $emailMime,
            $this->eventDispatcher,
            $this->ntEventListenerSend,
            $this->ntEventListenerMailbox,
        );
    }
}
