<?php

namespace Nicotec\MailboxBundle\Manager;

use Doctrine\ORM\EntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManagerDecorator;
use Doctrine\Persistence\ObjectRepository;

/**
 * @deprecated
 * Class MailboxManager
 * @package Nicotec\MailboxBundle\Manager
 */
class MailboxManager extends ObjectManagerDecorator
{
    private $registry;
    private $dbDriver;
    private $rootDir = [
        'orm' => 'Entity',
        'mongodb' => 'Document',
    ];

    public function __construct(ManagerRegistry $registry, string $ntMailboxDbDriver, string $ntMailboxManager = null)
    {
        $this->registry = $registry;
        $this->dbDriver = $ntMailboxDbDriver;
        $this->wrapped = $this->registry->getManager($ntMailboxManager);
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

    public function clear(): void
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
