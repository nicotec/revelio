<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchStrategyFilter;
use Nicotec\CrmBundle\Entity\Method as MT;

#[ApiResource(shortName: 'ntshInvestorSociety')]
#[ORM\Table(name: 'ntsh_investor_society')]
#[ORM\Entity]
#[ORM\Index(columns: ["id_old"])]
#[ORM\HasLifecycleCallbacks]
class InvestorSociety
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;

    #[ORM\Column(type: Types::STRING, nullable: false)]
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(SearchStrategyFilter::class)]
    protected string $name;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }
}
