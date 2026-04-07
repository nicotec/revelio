<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait PersonShareholder
{
    /** Actionnaire au nominatif */
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isRegisteredShareholder = null;

    /** Actionnaire au porteur */
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isBearerShareholder = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $ccn = null;

    public function getIsRegisteredShareholder(): ?bool
    {
        return $this->isRegisteredShareholder;
    }

    public function setIsRegisteredShareholder(?bool $isRegisteredShareholder): self
    {
        $this->isRegisteredShareholder = $isRegisteredShareholder;

        return $this;
    }

    public function getIsBearerShareholder(): ?bool
    {
        return $this->isBearerShareholder;
    }

    public function setIsBearerShareholder(?bool $isBearerShareholder): self
    {
        $this->isBearerShareholder = $isBearerShareholder;

        return $this;
    }

    public function getCcn(): ?string
    {
        return $this->ccn;
    }

    public function setCcn(?string $ccn): self
    {
        $this->ccn = $ccn;

        return $this;
    }
}
