<?php

namespace Nicotec\EmailingBundle\Entity\External;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Entity\Bounce;

trait NtEmailingBounce
{
    abstract public function getEmail(): ?string;

    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\ManyToOne(targetEntity: Bounce::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Bounce $ntEmBounce;

    public function getNtEmBounce(): ?Bounce
    {
        return $this->ntEmBounce;
    }

    public function setNtEmBounce(?Bounce $ntEmBounce): self
    {
        $this->ntEmBounce = $ntEmBounce;

        return $this;
    }
}
