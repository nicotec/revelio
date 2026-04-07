<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait IsDeceased
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isDeceased = null;

    public function getIsDeceased(): ?bool
    {
        return $this->isDeceased;
    }

    public function setIsDeceased(?bool $isDeceased): self
    {
        $this->isDeceased = $isDeceased;

        return $this;
    }
}
