<?php

namespace Nicotec\MailboxBundle\EventSubscriber;

use Nicotec\MailboxBundle\EventListener\EmailMessageEvent;
use Nicotec\MailboxBundle\Repository\EmailRepository;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class MessageSubscriber implements EventSubscriberInterface
{
    public function __construct(private EmailRepository $emailRepository)
    {
    }

    public function compose(EmailMessageEvent $event): void
    {
        $this->emailRepository->createByMessage($event->getEmailMessage());
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailMessageEvent::NAME => 'compose',
        ];
    }
}
