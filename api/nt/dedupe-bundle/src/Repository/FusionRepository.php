<?php

namespace Nicotec\DedupeBundle\Repository;

use Doctrine\ORM\QueryBuilder;
use Nicotec\DedupeBundle\Entity\Fusion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Model\FusionRepositoryInterface;

class FusionRepository extends ServiceEntityRepository implements FusionRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fusion::class);
    }

    private function byProfile(Profile $profile, $percentMin): QueryBuilder
    {
        return $this->createQueryBuilder('a')
            ->where('a.profile = :profile')
            ->andWhere('a.percent >= :percentMin')
            //            ->andWhere('a.isLock = :isLock')
            //            ->setParameter('isLock', false)
            ->setParameter('profile', $profile)
            ->setParameter('percentMin', $percentMin)
            ->addOrderBy('a.modelDeleteUpdated');
    }

    private function byForCount(Profile $profile, $percentMin, $isOk, $isNotOk): int
    {
        return $this->byProfile($profile, $percentMin)
            ->select('count(a.id)')
            ->andWhere('a.isOk = :isOk AND a.isNotOk = :isNotOk AND a.isFusionDelete = 0')
            ->setParameter('isOk', $isOk)
            ->setParameter('isNotOk', $isNotOk)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function byIsNoValid(Profile $profile, $percentMin): ?array
    {
        return $this->byProfile($profile, $percentMin)
            ->andWhere('a.isOk = 0 AND a.isNotOk = 0')
            ->getQuery()
            ->getArrayResult();
    }

    public function byIsValid(Profile $profile): ?array
    {
        return $this->byProfile($profile, 0)
            ->andWhere('a.isOk = 1 AND a.isNotOk = 0 AND a.isFusionDelete = 0')
            ->getQuery()
            ->getArrayResult();
    }

    public function countNoDealings(Profile $profile): int
    {
        return $this->byForCount($profile, 0, false, false);
    }

    public function countIsOk(Profile $profile): int
    {
        return $this->byForCount($profile, 0, true, false);
    }

    public function countIsNotOk(Profile $profile): int
    {
        return $this->byForCount($profile, 0, false, true);
    }

    public function countResults(Profile $profile, $percentMin): int
    {
        return $this->byForCount($profile, $percentMin, false, false);
    }

    public function countTotal(Profile $profile, $percentMin = 0): int
    {
        return $this->byProfile($profile, $percentMin)
            ->select('count(a)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function updateValidType(Profile $profile, $type, $results, $isLockOff = false): void
    {
        $qb = $this->createQueryBuilder('a');
        $qb->update();
        $qb->where('a.profile = :profile');
        $qb->setParameter('profile', $profile);

        if ($type == 'y') {
            $qb->set('a.isOk', 1);
            $qb->set('a.isNotOk', 0);
        } else {
            $qb->set('a.isOk', 0);
            $qb->set('a.isNotOk', 1);
        }

        //empêche le traitement des doublons bloqués si non forcé
        if ($isLockOff == false) {
            $qb->andWhere('a.isLock != 1');
        }

        $qb->andWhere($qb->expr()->in('a.id', $results));
        $qb->getQuery()->execute();
    }

    public function updateResetType(Profile $profile): void
    {
        $this->createQueryBuilder('a')
            ->update()
            ->set('a.isOk', 0)
            ->set('a.isNotOk', 0)
            ->where('a.profile = :profile')
            ->setParameter('profile', $profile)
            ->getQuery()
            ->execute();
    }
}
