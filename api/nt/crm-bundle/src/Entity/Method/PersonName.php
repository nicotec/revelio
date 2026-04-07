<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait PersonName
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $firstname = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $lastname = null;

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): self
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): self
    {
        $this->lastname = $lastname;

        return $this;
    }
}
