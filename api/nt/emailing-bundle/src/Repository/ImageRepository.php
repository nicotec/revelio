<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\Image;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\CampaignLang;

class ImageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Image::class);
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
}
