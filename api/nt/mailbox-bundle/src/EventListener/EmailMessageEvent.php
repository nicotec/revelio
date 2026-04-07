<?php

namespace Nicotec\MailboxBundle\EventListener;

use Symfony\Component\Mime\Email;
use Symfony\Contracts\EventDispatcher\Event;

class EmailMessageEvent extends Event
{
    public const NAME = 'nt.mailbox.message';

    public function __construct(private Email $emailMessage)
    {
    }

    public function getEmailMessage(): Email
    {
        return $this->emailMessage;
    }
}
