<?php

namespace Nicotec\DedupeBundle\Manager;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManagerDecorator;
use Nicotec\DedupeBundle\Adapter\DedupeAdapterInterface;
use Nicotec\DedupeBundle\Adapter\DedupeOdmAdapter;
use Nicotec\DedupeBundle\Adapter\DedupeOrmAdapter;
use Nicotec\DedupeBundle\Fusion\AbstractDedupeFusion;
use Nicotec\DedupeBundle\Fusion\DedupeOdmFusion;
use Nicotec\DedupeBundle\Fusion\DedupeOrmFusion;

class DedupeManager extends ObjectManagerDecorator
{
    const STORAGE_ORM = 'orm';
    const STORAGE_MONGODB = 'mongodb';

    private DedupeOrmFusion|DedupeOdmFusion $dof;
    private DedupeOrmAdapter|DedupeOdmAdapter $doa;

    public function __construct(private ManagerRegistry $registry, private string $ntDedupeDbDriver, string $ntDedupeManager = null)
    {
        $this->wrapped = $this->registry->getManager($ntDedupeManager);
    }

    private function getModelName($className = null)
    {
        $dir = false;

        if ($this->ntDedupeDbDriver === self::STORAGE_ORM) {
            $dir = 'Entity';
        } elseif ($this->ntDedupeDbDriver === self::STORAGE_MONGODB) {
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

    public function getRepository($className)
    {
        return parent::getRepository($this->getModelName($className));
    }

    public function find($className, $id)
    {
        return parent::find($this->getModelName($className), $id);
    }

    public function clear($objectName = null): void
    {
        parent::clear($this->getModelName($objectName));
    }

    public function deleteLifecycleCallbacks(string $className): void
    {
        if ($this->ntDedupeDbDriver === self::STORAGE_ORM) {
            /** @var \Doctrine\ORM\Mapping\ClassMetadata $cm */
            $cm = $this->wrapped->getClassMetadata($className);
            $cm->setLifecycleCallbacks([]);
        } elseif ($this->ntDedupeDbDriver === self::STORAGE_MONGODB) {
            //@todo
        }
    }

    public function getAdapter(): DedupeAdapterInterface
    {
        if (!$this->doa) {
            if ($this->ntDedupeDbDriver === self::STORAGE_ORM) {
                $this->doa = new DedupeOrmAdapter($this);
            } elseif ($this->ntDedupeDbDriver === self::STORAGE_MONGODB) {
                $this->doa = new DedupeOdmAdapter($this);
            } else {
                throw new \Exception('dbDriver error: ' . $this->ntDedupeDbDriver);
            }
        }

        return $this->doa;
    }

    public function getFusion(): AbstractDedupeFusion
    {
        if (!$this->dof) {
            if ($this->ntDedupeDbDriver === self::STORAGE_ORM) {
                $this->dof = new DedupeOrmFusion($this);
            } elseif ($this->ntDedupeDbDriver === self::STORAGE_MONGODB) {
                $this->dof = new DedupeOdmFusion($this);
            } else {
                throw new \Exception('dbDriver error: ' . $this->ntDedupeDbDriver);
            }
        }

        return $this->dof;
    }
}
