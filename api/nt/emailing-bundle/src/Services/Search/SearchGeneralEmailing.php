<?php

namespace Nicotec\EmailingBundle\Services\Search;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr;
use Nicotec\CrmBundle\Services\Search\General\AbstractSearchGeneral;
use Nicotec\EmailingBundle\Entity\Attachment;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Entity\Recipient;

class SearchGeneralEmailing extends AbstractSearchGeneral
{
    private Expr $expr;

    public function __construct(private readonly EntityManagerInterface $em)
    {
        $this->expr = $this->em->getExpressionBuilder();
    }

    public function execute(): self
    {
        $this->getCampagnes();
        $this->getModelNewsletters();
        $this->getAttachments();
        $this->getRecipients();

        return $this;
    }

    private function getCampagnes(): void
    {
        $campaignRep = $this->em->getRepository(Campaign::class);
        $campaigns = $campaignRep->createQueryBuilder('a')
            ->select('a.id, cls.subject as element, a.updated as updated')
            ->leftJoin('a.campaignLangs', 'cls')
            ->where($this->expr->like('cls.subject', $this->expr->literal('%' . $this->getText() . '%')))
            ->andWhere('a.isTest = 0')
            ->setMaxResults(100)
            ->orderBy('a.created', 'DESC');

        $this->addResults('Campaigns', 100, $campaignRep, $campaigns);
    }

    private function getAttachments(): void
    {
        $attachmentRep = $this->em->getRepository(Attachment::class);
        $attachments = $attachmentRep->createQueryBuilder('a')
            ->select('a.id, a.filename as element, a.updated as updated')
            ->where($this->expr->like('a.filename', $this->expr->literal('%' . $this->getText() . '%')))
            ->setMaxResults(100)
            ->orderBy('a.created', 'DESC');

        $this->addResults('Attachments', 100, $attachmentRep, $attachments);
    }

    private function getRecipients(): void
    {
        $recipientRep = $this->em->getRepository(Recipient::class);
        $recipients = $recipientRep->createQueryBuilder('a')
            ->select('a.id, a.email as element, a.firstname as element2, a.lastname as element3, campaignLangs.subject as element4, a.updated as updated')
            ->leftJoin('a.campaign', 'campaign')
            ->leftJoin('campaign.campaignLangs', 'campaignLangs')
            ->where($this->expr->like('a.lastname', $this->expr->literal('%' . $this->getText() . '%')))
            ->orWhere($this->expr->like('a.email', $this->expr->literal('%' . $this->getText() . '%')))
            ->setMaxResults(100)
            ->orderBy('a.created', 'DESC');

        $this->addResults('Recipients', 100, $recipientRep, $recipients);
    }

    private function getModelNewsletters(): void
    {
        $mnRep = $this->em->getRepository(ModelNewsletter::class);
        $mns = $mnRep->createQueryBuilder('a')
            ->select('a.id, cls.subject as element, a.updated as updated')
            ->leftJoin('a.modelNewsletterLangs', 'cls')
            ->where($this->expr->like('cls.subject', $this->expr->literal('%' . $this->getText() . '%')))
            ->setMaxResults(100)
            ->orderBy('a.created', 'DESC');

        $this->addResults('ModelNewsletters', 100, $mnRep, $mns);
    }
}
