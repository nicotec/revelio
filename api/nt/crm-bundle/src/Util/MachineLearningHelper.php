<?php

namespace Nicotec\CrmBundle\Util;


use Nicotec\CrmBundle\Entity\MachineLearning;

class MachineLearningHelper
{
    /**
     * @param MachineLearning[] $machineLearnings
     */
    public function __construct(private array $machineLearnings = [])
    {
    }

    public function getIsResults(): bool
    {
        if (count($this->machineLearnings) > 0) {
            return true;
        }

        return false;
    }

    public function getCount(): int
    {
        return count($this->machineLearnings);
    }

    public function findFirstResult(): ?MachineLearning
    {
        if ($this->getCount() > 0) {
            return $this->machineLearnings[0];
        }

        return null;
    }

    public function getResults(): array
    {
        return $this->machineLearnings;
    }
}
