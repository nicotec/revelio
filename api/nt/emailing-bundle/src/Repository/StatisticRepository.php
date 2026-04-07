<?php

namespace Nicotec\EmailingBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Statistic;

class StatisticRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Statistic::class);
    }

    public function getOneSlug(string $slug, ?Campaign $campaign = null, bool $force = false)
    {
        $statistic = $this->findOneBy([
            'campaign' => $campaign,
            'slug' => $slug,
        ]);

        if (!$statistic) {
            $statistic = (new Statistic())
                ->setCampaign($campaign)
                ->setSlug($slug);

            $this->_em->persist($statistic);
        }

        return $statistic;

//        return $statistic
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.campaign = :campaign')
//            ->andWhere('a.slug = :slug')
//            ->andWhere('a.updated = :updated')
//            ->setParameters([
//                'campaign' => $campaign,
//                'slug' => $slug,
//            ]);
    }
}
