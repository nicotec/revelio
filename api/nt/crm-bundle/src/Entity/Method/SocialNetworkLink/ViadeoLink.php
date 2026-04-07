<?php

namespace Nicotec\CrmBundle\Entity\Method\SocialNetworkLink;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait ViadeoLink
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $viadeo = null;

    public function getViadeo(): ?string
    {
        return $this->viadeo;
    }

    public function setViadeo($viadeo): self
    {
        $this->viadeo = $viadeo;

        return $this;
    }
}
