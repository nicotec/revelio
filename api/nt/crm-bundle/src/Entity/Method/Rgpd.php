<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait Rgpd
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\DateFilter::class)]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $rgpdDate = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, length: 1000, nullable: true)]
    protected ?string $rgpdInfo = null;

    public function getRgpdDate(): ?DateTimeInterface
    {
        return $this->rgpdDate;
    }

    public function setRgpdDate(?DateTimeInterface $rgpdDate): self
    {
        $this->rgpdDate = $rgpdDate;

        return $this;
    }

    public function getRgpdInfo(): ?string
    {
        return $this->rgpdInfo;
    }

    public function setRgpdInfo(?string $rgpdInfo): self
    {
        $this->rgpdInfo = $rgpdInfo;

        return $this;
    }
}
