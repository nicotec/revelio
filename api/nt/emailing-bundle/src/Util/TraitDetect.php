<?php

namespace Nicotec\EmailingBundle\Util;

use Doctrine\ORM\EntityManagerInterface;

class TraitDetect
{
    private array $emClassNames = [];

    public function __construct(private array $list = [])
    {
    }

    public function isClassUses($trait, string $className): bool
    {
        $this->resetList();
        $this->assemblyClassUses($className);

        if (array_search($trait, $this->getList())) {
            return true;
        }

        return false;
    }

    private function resetList(): void
    {
        $this->list = [];
    }

    private function addList($element): void
    {
        $this->list[] = $element;
    }

    private function getList(): array
    {
        return $this->list;
    }

    private function assemblyClassUses(string $className): void
    {
        foreach (class_uses($className) as $classUse) {
            $this->addList($classUse);
            $this->assemblyClassUses($classUse);
        }
    }

    public function getClassNames(EntityManagerInterface $em, string $traitName): array
    {
        $database = $em->getConnection()->getDatabase();

        if (!isset($this->emClassNames[$database])) {
            $allClassNames = $em->getConfiguration()->getMetadataDriverImpl()->getAllClassNames();
            $allClasses = [];

            foreach ($allClassNames as $allClassName) {
                if ($this->isClassUses($traitName, $allClassName)) {
                    $allClasses[] = $allClassName;
                }
            }

            $this->emClassNames[$database] = $allClasses;
        }

        return $this->emClassNames[$database];
    }
}
