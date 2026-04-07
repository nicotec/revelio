<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\RegexpFilter;

trait Country
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class, strategy: 'exact')]
    #[ApiFilter(RegexpFilter::class)]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $country = null;

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $this->country = $country;

        return $this;
    }
}
