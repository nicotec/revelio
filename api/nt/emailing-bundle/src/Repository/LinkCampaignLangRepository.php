<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Nicotec\EmailingBundle\Entity\LinkType;
use Nicotec\EmailingBundle\Entity\CampaignLang;

class LinkCampaignLangRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkCampaignLang::class);
    }

    public function deleteByNum(CampaignLang $campaignLang, $num, string $operation = '>'): void
    {
        $this->createQueryBuilder('a')
            ->delete()
            ->where('a.campaignLang = :campaignLang')
            ->andWhere('a.num ' . $operation . ' ' . $num)
            ->setParameter('campaignLang', $campaignLang)
            ->getQuery()
            ->execute();
    }

    public function findUnsubscribe(CampaignLang $campaignLang): ?LinkCampaignLang
    {
        $linkType = $this->_em->getRepository(LinkType::class)
            ->findOneBy(['code' => LinkType::CODE_UNSUBSCRIBE]);

        return $this->findOneBy(['campaignLang' => $campaignLang, 'linkType' => $linkType]);
    }

    public function statClicks(CampaignLang $campaignLang): array
    {
        $results = [];

        foreach ($campaignLang->getLinkCampaignLangs() as $index => $linkCampaignLang) {
           $nbTotal= $campaignLang->getCampaign()->getCountAddress();
           $nb = $this->_em->getRepository(LinkClick::class)->nbClickDistinct($linkCampaignLang);

            $results[] = [
                'urlOrigin' => $linkCampaignLang->getUrlOrigin(),
                'nb' =>$nb,
                'percent' => round($nb * 100 / $nbTotal,2),
            ];
        }

        return $results;
    }

}
