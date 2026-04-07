<?php

namespace Nicotec\EmailingBundle\Manager;

use Doctrine\ORM\EntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManagerDecorator;
use Doctrine\Persistence\ObjectRepository;
use Nicotec\EmailingBundle\Entity\NtEmBounce;

/**
 * @deprecated
 */
class EmailingManager extends ObjectManagerDecorator
{
    private $registry;
    private $dbDriver;
    private $ntEmClassNames = null;
    private $rootDir = [
        'orm' => 'Entity',
        'mongodb' => 'Document',
    ];

    public function __construct(ManagerRegistry $registry, string $ntEmDbDriver, string $ntEmManager = null)
    {
        $this->registry = $registry;
        $this->dbDriver = $ntEmDbDriver;
        $this->wrapped = $this->registry->getManager($ntEmManager);
    }

    public function getntemClassNames(): array
    {
        if ($this->ntEmClassNames === null) {
            $this->ntEmClassNames = [];

            foreach ($this->wrapped->getMetadataFactory()->getAllMetadata() as $metadatas) {
                if (in_array(NtEmBounce::class, class_uses($metadatas->getName()))) {
                    $this->ntEmClassNames[] = $metadatas->getName();
                }
            }
        }

        return $this->ntEmClassNames;
    }

    private function getModelName(string $className): string
    {
        return str_replace(['\Entity\\', '\Document\\'], '\\' . $this->rootDir[$this->dbDriver] . '\\', $className);
    }

    public function createModel($className = null): object
    {
        $class = $this->getModelName($className);

        return new $class;
    }

    /**
     * @param string $className
     * @return ObjectRepository|EntityRepository
     */
    public function getRepository($className)
    {
        return parent::getRepository($this->getModelName($className));
    }

    /**
     * @param string $className
     * @param mixed $id
     * @return object|null
     */
    public function find($className, $id)
    {
        return parent::find($this->getModelName($className), $id);
    }

    public function clear($objectName = null): void
    {
        parent::clear();
    }

    public function deleteLifecycleCallbacks(string $className): void
    {
        if ($this->dbDriver === 'orm') {
            /** @var \Doctrine\ORM\Mapping\ClassMetadata $cm */
            $cm = $this->wrapped->getClassMetadata($className);
            $cm->setLifecycleCallbacks([]);
        } elseif ($this->dbDriver === 'mongodb') {
            //@todo
        }
    }
}
