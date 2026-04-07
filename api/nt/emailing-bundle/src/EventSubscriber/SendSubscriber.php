<?php

namespace Nicotec\EmailingBundle\EventSubscriber;

use Nicotec\EmailingBundle\EventListener\SendEvent;
use Nicotec\EmailingBundle\Services\SendSimple;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class SendSubscriber implements EventSubscriberInterface
{
    public function __construct(private SendSimple $sendSimple)
    {
    }

    public function send(SendEvent $event): void
    {
        $this->sendSimple->send($event->getMessage());
    }

    public static function getSubscribedEvents(): array
    {
        return [
            SendEvent::NAME => 'send',
        ];
    }
}
