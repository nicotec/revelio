<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait IsAddressPostalUnsubscribe
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\BooleanFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isAddressPostalUnsubscribe = null;

    public function getIsAddressPostalUnsubscribe(): ?bool
    {
        return $this->isAddressPostalUnsubscribe;
    }

    public function setIsAddressPostalUnsubscribe(?bool $isAddressPostalUnsubscribe): self
    {
        $this->isAddressPostalUnsubscribe = $isAddressPostalUnsubscribe;

        return $this;
    }
}
