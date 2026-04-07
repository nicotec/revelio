<?php

namespace Nicotec\EmailingBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Domain;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Message;

class SendSimple
{
    public function __construct(private EntityManagerInterface $em,
                                private EmailMarketingSelect   $emailMarketingSelect,

    )
    {
    }

    public function send(Message|Email|TemplatedEmail $message): void
    {
        if (isset($message->getFrom()[0])) {
            $from = $message->getFrom()[0]->getAddress();
        } else {
            return;
        }

        $domainName = substr(strstr($from, '@'), 1);

        $domain = $this->em->getRepository(Domain::class)->findOneBy(['name' => $domainName]);

        if (!$domain) {
            return;
        }

        $ems = $this->emailMarketingSelect->getInstance($domain);

        if ($signer = $ems->getSigner()) {
            $message = $signer->sign($message);
        } else {
            return;
        }

        $ems->mailer()->send($message);
    }
}
