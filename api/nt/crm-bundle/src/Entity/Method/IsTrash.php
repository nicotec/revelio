<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait IsTrash
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isTrash = null;

    public function getIsTrash(): ?bool
    {
        return $this->isTrash;
    }

    public function setIsTrash(?bool $isTrash): self
    {
        $this->isTrash = $isTrash;

        return $this;
    }
}
