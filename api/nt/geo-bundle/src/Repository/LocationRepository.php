<?php

namespace Nicotec\GeoBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\GeoBundle\Entity\Location;
use Nicotec\GeoBundle\Manager\GeoManager;

class LocationRepository extends ServiceEntityRepository implements LocationRepositoryInterface
{
    private $om;

    public function __construct(ManagerRegistry $registry, GeoManager $geoManager)
    {
        $this->om = $geoManager;

        parent::__construct($registry, Location::class);
    }

    public function iniBddImportLocation(string $modelName): bool
    {
        return $this->om->getRepository($modelName)->createQueryBuilder('a')
            ->update()
            ->set('a.geoLocationAt', date('YmdHis'))
            ->where('a.geoLocationAt IS NULL')
            ->andWhere('a.geoLatitude != 0 AND a.geoLatitude IS NOT NULL')
            ->andWhere('a.geoLongitude != 0 AND a.geoLongitude IS NOT NULL')
            ->getQuery()
            ->execute();
    }

    public function findAllToUpdateLocation(string $modelName, string $attributeUpdated): ?array
    {
        return $this->om->getRepository($modelName)->createQueryBuilder('a')
            ->select('a.id')
            ->where('a.geoLocationAt < a.' . $attributeUpdated . ' OR a.geoLocationAt IS NULL')
            ->orderBy('a.' . $attributeUpdated, 'desc')
            ->getQuery()
            ->execute();
    }

    public function resetErrorLocation(string $modelName): ?array
    {
        return $this->om->getRepository($modelName)->createQueryBuilder('a')
            ->update()
            ->set('a.geoLocationAt', ':geoLocationAt')
            ->set('a.geoIsError', ':geoIsError')
            ->setParameters([
                'geoLocationAt' => null,
                'geoIsError'    => false,
            ])
            ->where('a.geoIsError = 1')
            ->getQuery()
            ->execute();
    }

    public function countWaiting(string $modelName, string $attributeUpdated): int
    {
        return $this->om->getRepository($modelName)->createQueryBuilder('a')
            ->select('count(a.id)')
            ->where('a.geoLocationAt < a.' . $attributeUpdated . ' OR a.geoLocationAt IS NULL')
            ->andWhere('a.geoIsError = 0 OR a.geoIsError IS NULL')
            ->andWhere('a.geoIsDisable = 0 OR a.geoIsDisable IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
