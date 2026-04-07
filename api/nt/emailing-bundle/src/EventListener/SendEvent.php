<?php

namespace Nicotec\EmailingBundle\EventListener;

use Symfony\Component\Mime\Message;
use Symfony\Contracts\EventDispatcher\Event;

class SendEvent extends Event
{
    public const NAME = 'nt.emailing.send';

    public function __construct(private Message $message)
    {
    }

    public function getMessage(): Message
    {
        return $this->message;
    }
}
