<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait PostalAddressAll
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressStreet = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressPlace = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressFloorDoor = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressBuilding = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressCity = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressZipcode = null;

    public function getAddressStreet(): ?string
    {
        return $this->addressStreet;
    }

    public function setAddressStreet(?string $addressStreet): self
    {
        $this->addressStreet = $addressStreet;

        return $this;
    }

    public function getAddressPlace(): ?string
    {
        return $this->addressPlace;
    }

    public function setAddressPlace(?string $addressPlace): self
    {
        $this->addressPlace = $addressPlace;

        return $this;
    }

    public function getAddressFloorDoor(): ?string
    {
        return $this->addressFloorDoor;
    }

    public function setAddressFloorDoor(?string $addressFloorDoor): self
    {
        $this->addressFloorDoor = $addressFloorDoor;

        return $this;
    }

    public function getAddressBuilding(): ?string
    {
        return $this->addressBuilding;
    }

    public function setAddressBuilding(?string $addressBuilding): self
    {
        $this->addressBuilding = $addressBuilding;

        return $this;
    }

    public function getAddressCity(): ?string
    {
        return $this->addressCity;
    }

    public function setAddressCity(?string $addressCity): self
    {
        $this->addressCity = $addressCity;

        return $this;
    }

    public function getAddressZipcode(): ?string
    {
        return $this->addressZipcode;
    }

    public function setAddressZipcode(?string $addressZipcode): self
    {
        $this->addressZipcode = $addressZipcode;

        return $this;
    }
}
