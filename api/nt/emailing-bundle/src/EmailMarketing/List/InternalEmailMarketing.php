<?php

namespace Nicotec\EmailingBundle\EmailMarketing\List;

use Nicotec\EmailingBundle\EmailMarketing\AbstractList;
use Nicotec\EmailingBundle\EmailMarketing\InternalImap;
use Symfony\Component\Mailer\MailerInterface;

class InternalEmailMarketing extends AbstractList
{
    const SLUG = 'internal';
    const SPF_DOMAIN = 'include:emailing.fdmanagement.fr'; //@todo

    public function getSlug(): string
    {
        return self::SLUG;
    }

    public function getSpfDomain(): string
    {
        return self::SPF_DOMAIN;
    }

    public function getIsInternalActiveDkim(): bool
    {
        return true;
    }

    public function getBounces(): int
    {
        $internalImap = new InternalImap($this->getEntityManager());
        $internalImap->setOutput($this->getOutput());

        return $internalImap->readAndClassifyReturns();
    }

    public function updateBounces(): int
    {
        $internalImap = new InternalImap($this->getEntityManager());
        $internalImap->setOutput($this->getOutput());
        $nb = $internalImap->readAndClassifyReturns();

        $this->updateToBdd();

        return $nb;
    }

    public function getComplaints()
    {

    }

    public function updateComplaints(): int
    {
        return 0;
    }

    public function mailer(): MailerInterface
    {
        return $this->getMailerDefault();
    }

    public function updateDomain()
    {

    }
}
