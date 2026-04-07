<?php

namespace Nicotec\EventBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\EmailType;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Util\EmailSend\Assembly;
use Nicotec\EventBundle\Util\EmailSend\Distribution;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\RouterInterface;
use Twig\Environment;

class EmailSend
{
    public function __construct(private EntityManagerInterface   $em,
                                private RequestStack             $requestStack,
                                private MailerInterface          $mailer,
                                private RouterInterface          $router,
                                private KernelInterface          $kernel,
                                private Environment              $twig,
                                private EventDispatcherInterface $eventDispatcher,
                                private string                   $ntEventEmailDevSend,
                                private string                   $ntEventListenerSend,
                                private string                   $ntEventListenerMailbox,
    )
    {
    }

    private function assembly(string $emailType): Assembly
    {
        return (new Assembly(
            $this->em,
            $this->requestStack,
            $this->mailer,
            $this->router,
            $this->kernel,
            $this->twig,
            $this->eventDispatcher,
            $emailType,
            $this->ntEventEmailDevSend,
            $this->ntEventListenerSend,
            $this->ntEventListenerMailbox,
        ));
    }

    public function getTransformSlug(string $slug): string
    {
        return lcfirst(Container::camelize('get_' . $slug));
    }

    public function getUserRegistration(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::user_registration)->addUserClub($userClub)->execute();
    }

    public function getUserJustificatory(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::user_justificatory)->addUserClub($userClub)->execute();
    }

    public function getUserValidation(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::user_validation)->addUserClub($userClub)->execute();
    }

    public function getUserPasswordReminder(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::user_password_reminder)->addPasswordReminder($userClub)->execute();
    }

    public function getUserEventPreregistration(UserClub $userClub, Event $event): Distribution
    {
        return $this->assembly(EmailType::user_event_preregistration)->addUserClub($userClub)->addEvent($event)->execute();
    }

    public function getUserEventRegistration(UserClub $userClub, Event $event): Distribution
    {
        return $this->assembly(EmailType::user_event_registration)->addUserClub($userClub)->addEvent($event)->execute();
    }

    public function getUserEventValidation(UserClub $userClub, Event $event): Distribution
    {
        return $this->assembly(EmailType::user_event_validation)->addUserClub($userClub)->addEvent($event)->addCalendarLink()->execute();
    }

    public function getUserEventRefuse(UserClub $userClub, Event $event): Distribution
    {
        return $this->assembly(EmailType::user_event_refuse)->addUserClub($userClub)->addEvent($event)->execute();
    }

    public function getUserEventConfirmation(UserClub $userClub, Event $event): Distribution
    {
        return $this->assembly(EmailType::user_event_confirmation)->addUserClub($userClub)->addEvent($event)->execute();
    }

    public function getUserEventWithdraw(UserClub $userClub, Event $event): Distribution
    {
        return $this->assembly(EmailType::user_event_withdraw)->addUserClub($userClub)->addEvent($event)->execute();
    }

    public function getUserAccountDeactivated(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::user_account_deactivated)->addUserClub($userClub)->execute();
    }

    public function getUserAccountDelete(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::user_account_delete)->addUserClub($userClub)->execute();
    }

    public function getAdminUserRegistration(UserClub $userClub): Distribution
    {
        return $this->assembly(EmailType::admin_user_registration)->addIsEmailToAdmin()->addUserClub($userClub)->execute();
    }

    public function getAdminEventRegistrationStart(): Distribution
    {
        return $this->assembly(EmailType::admin_event_registration_start)->addIsEmailToAdmin()->execute();
    }

    public function getAdminEventRegistrationEnd(): Distribution
    {
        return $this->assembly(EmailType::admin_event_registration_end)->addIsEmailToAdmin()->execute();
    }

    public function getAdminEventRegistrationFull(): Distribution
    {
        return $this->assembly(EmailType::admin_event_registration_full)->addIsEmailToAdmin()->execute();
    }
}
