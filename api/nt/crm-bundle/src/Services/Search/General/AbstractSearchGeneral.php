<?php

namespace Nicotec\CrmBundle\Services\Search\General;

use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;

abstract class AbstractSearchGeneral implements SearchGeneralInterface
{
    private ?string $text = null;
    private array $times = [];
    private int $count = 0;
    private array $titles = [];
    private array $entities = [];

    public function ini(?string $text): void
    {
        $this->text = $text;

        if ($text) {
            $this->execute();
        }
    }

    protected function getText(): ?string
    {
        return $this->text;
    }

    protected function addResults(string $name, int $max, EntityRepository $er, QueryBuilder $repository): void
    {
        $startTime = hrtime(true);

        //IDENTITY(a.campaign)
        $results = $repository
            ->getQuery()
            ->getArrayResult();

        $endTime = hrtime(true);
        $executionTime = ($endTime - $startTime);
        $executionTime /= 1e+6;
        $this->times[] = $executionTime;

//        if (($this->count = count($results)) > 0) {
        $this->titles[] = [
            'name' => $name,
            'time' => $executionTime,
            'classname' => $er->getClassName(),
            'count' => $this->count,
            'max' => $max
        ];

        $this->entities[] = $results;
//        }
    }

    public function getTimes(): array
    {
        return $this->times;
    }

    public function count(): int
    {
        return $this->count;
    }

    public function getTitles(): array
    {
        return $this->titles;
    }

    public function getEntities(): array
    {
        return $this->entities;
    }
}
