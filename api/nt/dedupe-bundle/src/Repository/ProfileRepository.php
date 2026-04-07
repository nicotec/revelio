<?php

namespace Nicotec\DedupeBundle\Repository;

use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Entity\Profile;
use DateTime;
use DateInterval;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\DedupeBundle\Model\ProfileRepositoryInterface;

class ProfileRepository extends ServiceEntityRepository implements ProfileRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Profile::class);
    }

    public function removeProfileObsoletes(): void
    {
        $date = new DateTime();
        $date->sub(new DateInterval('P5D'));

        $profiles = $this->createQueryBuilder('a')
            ->select('a.id')
            ->where('a.updated < :updated')
            ->setParameter('updated', $date)
            ->getQuery()
            ->getArrayResult();

        foreach ($profiles as $profile) {
            $profile = $this->find($profile['id']);

            $this->_em->getRepository(Fusion::class)->createQueryBuilder('a')
                ->delete()
                ->where('a.profile = :profile')
                ->setParameter('profile', $profile)
                ->getQuery()
                ->execute();

            $this->createQueryBuilder('a')
                ->delete()
                ->where('a.id = :id')
                ->setParameter('id', $profile)
                ->getQuery()
                ->execute();
        }
    }
}
