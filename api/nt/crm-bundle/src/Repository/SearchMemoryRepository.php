<?php

namespace Nicotec\CrmBundle\Repository;

use DateInterval;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\CrmBundle\Entity\SearchMemory;
use Symfony\Bundle\SecurityBundle\Security;

class SearchMemoryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private Security $security)
    {
        parent::__construct($registry, SearchMemory::class);
    }

    public function generateByType(string $type): SearchMemory
    {
        $dateNow = date_create();
        $dateNow->sub(new DateInterval('P1D'));

        $this->createQueryBuilder('a')
            ->delete()
            ->andWhere('a.type = :type')
            ->andWhere('a.user = :user')
            ->andWhere('a.updated < :updated')
            ->setParameters([
                'type' => $type,
                'user' => $this->security->getUser(),
                'updated' => $dateNow,
            ])
            ->getQuery()
            ->execute();

        $sm = (new SearchMemory())
            ->setType($type)
            ->setUser($this->security->getUser());
        $this->_em->persist($sm);
        $this->_em->flush();

        return $sm;
    }
}
