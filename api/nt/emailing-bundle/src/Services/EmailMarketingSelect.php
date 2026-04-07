<?php

namespace Nicotec\EmailingBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\EmailMarketing\AbstractList;
use Nicotec\EmailingBundle\EmailMarketing\List\InternalEmailMarketing;
use Nicotec\EmailingBundle\EmailMarketing\List\MailgunEmailMarketing;
use Nicotec\EmailingBundle\Entity\Domain;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;

class EmailMarketingSelect
{
    const INTERNAL = 'internal';
    const MAILGUN = 'mailgun';

    private array $emailMarketing = [];

    public function __construct(private EntityManagerInterface $em, private MailerInterface $mailer)
    {
    }

    /**
     * @return AbstractList[]
     */
    public function getEmailMarketingSelectAll(): array
    {
        return [
            self::INTERNAL => new InternalEmailMarketing(),
            self::MAILGUN => new MailgunEmailMarketing(),
        ];
    }

    private function match($slug): ?AbstractList
    {
        if (isset($this->getEmailMarketingSelectAll()[$slug])) {
            return $this->getEmailMarketingSelectAll()[$slug];
        }

        return null;
    }

    public function getInstance(Domain $domain, ?OutputInterface $output = null): ?AbstractList
    {
        $emn = $domain->getEmailMarketingName();

        if (!isset($this->emailMarketing[$emn])) {
            $this->emailMarketing[$emn] = $this->match($emn);
        }

        if (isset($this->emailMarketing[$emn])) {
            if ($emailMarketing = $this->emailMarketing[$emn]) {
                return $emailMarketing
                    ->setEntityManager($this->em)
                    ->setDomain($domain)
                    ->setMailerDefault($this->mailer)
                    ->setOutput($output);
            }
        }

        return null;
    }
}

