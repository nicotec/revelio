<?php

namespace Nicotec\CrmBundle\Services\User;

use App\Entity\User;
use App\Repository\UserRepository;
use DateInterval;
use DateTime;
use DateTimeInterface;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Util\User\MethodDoubleAuthenticationEnum;
use Nicotec\CrmBundle\Util\User\UserCrmInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface as TransportExceptionMailer;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Notifier\Exception\TransportExceptionInterface as TransportExceptionNotifier;
use Symfony\Component\Notifier\Message\SmsMessage;
use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Notifier\TexterInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\String\ByteString;

class UserSecurityHandler
{
    private ?Request $request = null;
    private ?string $message = null;
    private ?string $report = null;
    private ?string $url = null;
    private ?string $email = null;

    public function __construct(private EntityManagerInterface      $em,
                                private UserRepository              $userRepository,
                                private MailerInterface             $mailer,
                                RequestStack                        $requestStack,
                                private NotifierInterface           $notifier,
                                private TexterInterface             $texter,
                                private UserPasswordHasherInterface $passwordHasher,
                                private string                      $ntCrmEmailAdmin)
    {
        $this->request = $requestStack->getCurrentRequest();
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function getReport(): ?string
    {
        return $this->report;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getUserExist(?string $email): UserInterface|UserCrmInterface|null
    {
        return $this->userRepository->loadUserByIdentifier($email);
    }

    public function sendForgetPassword(?string $email, ?string $uri): bool
    {
        $user = $this->getUserExist($email);

        if (!$user) {
            $this->message = 'ntcrm.validation.userNotExist';

            return false;
        }

        $slug = ByteString::fromRandom(20);

        $user->setSlugForgetPassword($slug);
        $user->setDateForgetPassword(date_create());

        $this->em->flush();

        $this->url=$this->request->getSchemeAndHttpHost() . $uri . '?slug=' . $slug;

        $email = (new TemplatedEmail())
            ->from(new Address($this->ntCrmEmailAdmin, 'Fair Disclosure Management'))
            ->to($user->getEmail())
            ->subject('Your password reset request')
            ->htmlTemplate('@NicotecCrm/security/forgetPasswordHtml.html.twig')
            ->textTemplate('@NicotecCrm/security/forgetPasswordText.html.twig')
            ->context([
                'user' => $user,
                'slug' => $user->getSlugForgetPassword(),
                'url_login' => '/A-signin',
                'url_new_password' => $this->getUrl(),
                'email_support' => $this->ntCrmEmailAdmin,
            ]);

        try {
            $this->mailer->send($email);

            return true;
        } catch (TransportExceptionMailer $e) {
            $this->message = 'ntcrm.validation.transport';
            $this->report = $e->getCode() . ': ' . $e->getMessage();

            return false;
        }
    }

    public function isValidSlugForgetPassword(string $slug): bool
    {
        /** @var UserInterface|UserCrmInterface|null $user */
        $user = $this->userRepository->findOneBy(['slugForgetPassword' => $slug]);

        if ($user) {
            $this->email = $user->getEmail();

            /** @var DateTime $date */
            $date = $user->getDateForgetPassword();

            if ($date instanceof DateTimeInterface) {
                if (date_create() < $date->add(new DateInterval('PT1H'))) {
                    return true;
                }
            }
        }

        return false;
    }

    public function submitFormSlugForgetPassword(string $slug, string $passwordPlain): bool
    {
        if (!$this->isValidSlugForgetPassword($slug)) {
            $this->message = 'ntcrm.validation.expired';

            return false;
        }

        /** @var UserInterface|UserCrmInterface|null $user */
        $user = $this->userRepository->findOneBy(['slugForgetPassword' => $slug]);

        if (!$user) {
            $this->message = 'ntcrm.validation.userNotExist';

            return false;
        }

        if (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$#', $passwordPlain)) {
            $this->message = 'ntcrm.validation.passwordFormat';

            return false;
        }

//        die('*****');

        $user->setPassword($this->passwordHasher->hashPassword($user, $passwordPlain));
        $user->setSlugForgetPassword(null);
        $user->setDateForgetPassword(null);

        $this->em->flush();

        return true;
    }

    public function sendDoubleAuthentication(?string $email): bool
    {
        $user = $this->getUserExist($email);

        if ($user) {
            $user->setSlugDoubleAuthentication(rand(1000, 9999));
            $user->setDateDoubleAuthentication(new DateTime());
            $user->setNbTrailsDoubleAuthentication(0);

            if (!$user->getMethodDoubleAuthentication()) {
                if ($user->getPhone()) {
                    $user->setMethodDoubleAuthentication(MethodDoubleAuthenticationEnum::sms->value);
                } else {
                    $user->setMethodDoubleAuthentication(MethodDoubleAuthenticationEnum::email->value);
                }
            }

            $this->em->flush();

            return match ($user->getMethodDoubleAuthentication()) {
                MethodDoubleAuthenticationEnum::email->value => $this->sendDoubleAuthenticationEmail($user),
                MethodDoubleAuthenticationEnum::sms->value => $this->sendDoubleAuthenticationSms($user),
                MethodDoubleAuthenticationEnum::google_authenticator->value => $this->sendDoubleAuthenticationGoogleAuthenticator($user),
            };
        }

        return false;
    }

    private function sendDoubleAuthenticationEmail(User $user): bool
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->ntCrmEmailAdmin, 'Fair Disclosure Management'))
            ->to($user->getEmail())
            ->subject('Your password reset request')
//            ->htmlTemplate('@NicotecCrm/security/forgetPasswordHtml.html.twig')
//            ->textTemplate('@NicotecCrm/security/forgetPasswordText.html.twig')
            ->context([
                'user' => $user,
                'slug' => $user->getSlugDoubleAuthentication(),
                'url_login' => '/A-signin',
                'url_new_password' => '/A-signin',
                'email_support' => $this->ntCrmEmailAdmin,
            ]);

        die($user->getSlugDoubleAuthentication());
        try {
            $this->mailer->send($email);

            return true;
        } catch (TransportExceptionInterface $e) {
            return false;
        }
    }

    private function sendDoubleAuthenticationSms(User $user): bool
    {
        $sms = new SmsMessage(
            $user->getPhone(),
//            '+33670643101',
            'Double Authentication Code FDM : ' . $user->getSlugDoubleAuthentication()
        );

        try {
            $sentMessage = $this->texter->send($sms);
            echo '--' . $sentMessage->getMessageId()
                . '--' . $sentMessage->getOriginalMessage();
            return true;
        } catch (TransportExceptionNotifier $e) {
            return false;
        }

        return true;
    }

    private function sendDoubleAuthenticationGoogleAuthenticator(User $user): bool
    {
        return true;
    }

    public function isValidSlugDoubleAuthentication(string $slug): bool
    {
        /** @var UserInterface|UserCrmInterface|null $user */
        $user = $this->userRepository->findBy(['slugDoubleAuthentication' => $slug]);

        if ($user) {
            $date = $user->getDateForgetPassword();

            if ($date instanceof DateTimeInterface) {
                $dateNow = date_create();

                if ($dateNow < $date->add(new DateInterval('PT1H'))) {
                    return true;
                }
            }
        }

        return false;
    }
}
