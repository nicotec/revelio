<?php

namespace Nicotec\ShareholderBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\ShareholderBundle\Entity\Shareholder;

class ShareholderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Shareholder::class);
    }

    public function getStats(): array
    {
        return [
            'count' => $this->count([]),
        ];

    }
}
