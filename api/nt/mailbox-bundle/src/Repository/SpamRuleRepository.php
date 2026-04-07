<?php

namespace Nicotec\MailboxBundle\Repository;

use Nicotec\MailboxBundle\Entity\SpamRule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method SpamRule|null find($id, $lockMode = null, $lockVersion = null)
 * @method SpamRule|null findOneBy(array $criteria, array $orderBy = null)
 * @method SpamRule[]    findAll()
 * @method SpamRule[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SpamRuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SpamRule::class);
    }

    // /**
    //  * @return SpamRule[] Returns an array of SpamRule objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('s.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?SpamRule
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
