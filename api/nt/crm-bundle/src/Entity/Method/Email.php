<?php

namespace Nicotec\CrmBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait Email
{
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class, strategy: 'exact')]
//    #[ApiFilter(SearchStrategyFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $email = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = ($email && strlen($email) > 0) ? trim(strtolower($email)) : null;

        return $this;
    }
}
