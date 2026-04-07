<?php

namespace Nicotec\CrmBundle\Entity\Method\SocialNetworkLink;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait FacebookLink
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $facebook = null;

    public function getFacebook(): ?string
    {
        return $this->facebook;
    }

    public function setFacebook($facebook): self
    {
        $this->facebook = $facebook;

        return $this;
    }
}
