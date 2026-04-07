<?php

namespace Nicotec\CrmBundle\Entity\Method\SocialNetworkLink;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait LinkedinLink
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $linkedin = null;

    public function getLinkedin(): ?string
    {
        return $this->linkedin;
    }

    public function setLinkedin($linkedin): self
    {
        $this->linkedin = $linkedin;

        return $this;
    }
}
