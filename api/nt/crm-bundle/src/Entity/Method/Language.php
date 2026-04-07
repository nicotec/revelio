<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\RegexpFilter;

trait Language
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class, strategy: 'exact')]
    #[ApiFilter(RegexpFilter::class)]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

        return $this;
    }
}
