<?php

namespace Nicotec\CrmBundle\Services\Search;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\SearchMemory;
use Nicotec\CrmBundle\Repository\SearchMemoryRepository;

final class SearchMemoryExport
{
    /**
     * @var SearchMemory[]
     */
    private array $searchMemories = [];

    public function __construct(private EntityManagerInterface $em, private SearchMemoryRepository $searchMemoryRepository)
    {
    }

    public function create(string $type): self
    {
        if (!isset($this->searchMemories[$type])) {
            $this->searchMemories[$type] = $this->searchMemoryRepository->generateByType($type);
        }

        return $this;
    }

    public function getCurrent(string $type): ?SearchMemory
    {
        if (isset($this->searchMemories[$type])) {
            return $this->searchMemories[$type];
        }

        return null;
    }

    public function saveDql(string $type, string $entityName, string $dql): void
    {
        $this->create($type)
            ->getCurrent($type)
            ->setClassName($entityName)
            ->setDql($dql);

        $this->em->flush();
    }

    public function saveNbResult(string $type, int $nbResult = 0): void
    {
        $this->create($type)
            ->getCurrent($type)
            ->setNbResult($nbResult);

        $this->em->flush();
    }
}
