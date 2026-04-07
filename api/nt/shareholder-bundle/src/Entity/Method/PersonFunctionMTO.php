<?php

namespace Nicotec\ShareholderBundle\Entity\Method;

use Doctrine\ORM\Mapping as ORM;
use Nicotec\ShareholderBundle\Entity\PersonFunction;

trait PersonFunctionMTO
{
    #[ORM\ManyToOne(targetEntity: 'PersonFunction')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?PersonFunction $personFunction = null;

    public function getPersonFunction(): ?PersonFunction
    {
        return $this->personFunction;
    }

    public function setPersonFunction(?PersonFunction $personFunction): self
    {
        $this->personFunction = $personFunction;

        return $this;
    }
}
