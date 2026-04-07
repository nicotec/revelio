<?php

namespace Nicotec\CrmBundle\Entity\Method\SocialNetworkLink;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;

trait TwitterLink
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $twitter = null;

    public function getTwitter(): ?string
    {
        return $this->twitter;
    }

    public function setTwitter($twitter): self
    {
        $this->twitter = $twitter;

        return $this;
    }
}
