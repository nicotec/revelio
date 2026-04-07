<?php

namespace Nicotec\EventBundle\Util\EmailSend;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\EmailHisto;
use Nicotec\EventBundle\Entity\UserClub;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class Distribution
{
    public function __construct(private EntityManagerInterface   $em,
                                private MailerInterface          $mailer,
                                private ?UserClub                $userClub,
                                private Email                    $email,
                                private EventDispatcherInterface $eventDispatcher,
                                private string                   $ntEventListenerSend,
                                private string                   $ntEventListenerMailbox,
    )
    {
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function send(): void
    {
        //EmailHisto
        if ($this->userClub) {
            $emailHisto = (new EmailHisto())->setUserClub($this->userClub)->setSubject($this->email->getSubject());
            $this->em->persist($emailHisto);
            $this->em->flush();
        }

        //send
        if ($this->ntEventListenerSend) {
            if ($this->eventDispatcher->hasListeners($this->ntEventListenerSend::NAME)) {
                $ntEventListenerSend = new $this->ntEventListenerSend($this->getEmail());
                $this->eventDispatcher->dispatch($ntEventListenerSend, $ntEventListenerSend::NAME);
            }
        } else {
            $this->mailer->send($this->getEmail());
        }

        //mailbox
        if ($this->ntEventListenerMailbox) {
            if ($this->eventDispatcher->hasListeners($this->ntEventListenerMailbox::NAME)) {
                $ntEventListenerMailbox = new $this->ntEventListenerMailbox($this->getEmail());
                $this->eventDispatcher->dispatch($ntEventListenerMailbox, $ntEventListenerMailbox::NAME);
            }
        }
    }
}
