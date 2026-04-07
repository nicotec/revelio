<?php

namespace Nicotec\EventBundle\Repository;

use Nicotec\EventBundle\Entity\Config;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ConfigRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Config::class);
    }

    public function getConfigCurrent(): Config
    {
        return $this->_em->getRepository(Config::class)->findOneBy([]);
    }
}
