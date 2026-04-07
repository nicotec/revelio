<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait IsEmployee
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isEmployee = null;

    public function getIsEmployee(): ?bool
    {
        return $this->isEmployee;
    }

    public function setIsEmployee(?bool $isEmployee): self
    {
        $this->isEmployee = $isEmployee;

        return $this;
    }
}
