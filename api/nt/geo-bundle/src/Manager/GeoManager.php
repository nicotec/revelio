<?php

namespace Nicotec\GeoBundle\Manager;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\Persistence\ObjectManagerDecorator;
use Doctrine\Persistence\ObjectRepository;

/**
 * @deprecated
 */
class GeoManager extends ObjectManagerDecorator
{
    private $registry;
    private $dbDriver;

    public function __construct(ManagerRegistry $registry, string $ntGeoDbDriver, string $ntGeoManager = null)
    {
        $this->registry = $registry;
        $this->dbDriver = $ntGeoDbDriver;
        $this->wrapped = $this->registry->getManager($ntGeoManager);
    }

    private function getModelName($className = null)
    {
        $dir = false;

        if ($this->dbDriver === 'orm') {
            $dir = 'Entity';
        } elseif ($this->dbDriver === 'mongodb') {
            $dir = 'Document';
        }

        if ($className) {
            return str_replace(['\Entity\\', '\Document\\'], '\\' . $dir . '\\', $className);
        }

        return null;
    }

    public function createModel($className = null)
    {
        $class = $this->getModelName($className);

        return new $class;
    }

    public function getRepository($className): ObjectRepository
    {
        return parent::getRepository($this->getModelName($className));
    }

    public function find($className, $id): ?object
    {
        return parent::find($this->getModelName($className), $id);
    }

    public function clear(): void
    {
        parent::clear();
    }

    public function deleteLifecycleCallbacks(string $className): void
    {
        if ($this->dbDriver === 'orm') {
            /** @var ClassMetadata $cm */
            $cm = $this->wrapped->getClassMetadata($className);
            $cm->setLifecycleCallbacks([]);
        } elseif ($this->dbDriver === 'mongodb') {
            //@todo
        }
    }
}
