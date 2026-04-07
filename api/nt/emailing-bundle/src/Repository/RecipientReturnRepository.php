<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\RecipientReturn;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RecipientReturnRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RecipientReturn::class);
    }
}
