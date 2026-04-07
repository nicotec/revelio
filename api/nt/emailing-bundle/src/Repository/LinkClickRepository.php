<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\Recipient;

class LinkClickRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkClick::class);
    }

    public function add(LinkCampaignLang $linkCampaignLang, Recipient $recipient): void
    {
        $linkClick = new LinkClick();
        $linkClick->setLinkCampaignLang($linkCampaignLang);
        $linkClick->setRecipient($recipient);

        $this->_em->persist($linkClick);
        $this->_em->flush($linkClick);

        $this->_em->getRepository(Recipient::class)->read($recipient);
    }

    public function nbClickDistinct(LinkCampaignLang $linkCampaignLang)
    {
        /** @var LinkClick[] $linkClicks */
        return $this->createQueryBuilder('a')
            ->select('COUNT(DISTINCT r.id)')
            ->leftJoin('a.recipient', 'r')
            ->andWhere('a.linkCampaignLang = :linkCampaignLang')
            ->setParameters(['linkCampaignLang' => $linkCampaignLang])
            ->getQuery()
            ->getSingleScalarResult();
    }
}
