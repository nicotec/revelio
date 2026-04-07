<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait IsAddressPostalBounce
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isAddressPostalBounce = null;

    public function getIsAddressPostalBounce(): ?bool
    {
        return $this->isAddressPostalBounce;
    }

    public function setIsAddressPostalBounce(?bool $isAddressPostalBounce): self
    {
        $this->isAddressPostalBounce = $isAddressPostalBounce;

        return $this;
    }
}
