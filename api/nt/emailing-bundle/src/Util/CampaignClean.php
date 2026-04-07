<?php

namespace Nicotec\EmailingBundle\Util;

use DateInterval;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Campaign;

/**
 * @deprecated ?????
 */
class CampaignClean
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function bat()
    {
        $campaigns = $this->em->getRepository(Campaign::class)->createQueryBuilder('a')
            ->where('a.isTest = :isTest')
            ->andWhere('a.created < :created')
            ->setParameters([
                'isTest'  => true,
                'created' => (new DateTime)->sub((new DateInterval('P30d'))),
            ])
            ->getQuery()
            ->execute();

        foreach ($campaigns as $campaign) {
            $this->em->remove($campaign);
        }

        $this->em->flush();
    }

    public function clear()
    {

    }
}
