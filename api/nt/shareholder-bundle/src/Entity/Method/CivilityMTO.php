<?php

namespace Nicotec\ShareholderBundle\Entity\Method;

use Doctrine\ORM\Mapping as ORM;
use Nicotec\ShareholderBundle\Entity\Civility;

trait CivilityMTO
{
    #[ORM\ManyToOne(targetEntity: 'Civility')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Civility $civility = null;

    public function getCivility(): ?Civility
    {
        return $this->civility;
    }

    public function setCivility(?Civility $civility): self
    {
        $this->civility = $civility;

        return $this;
    }
}
