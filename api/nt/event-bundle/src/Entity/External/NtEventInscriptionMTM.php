<?php

namespace Nicotec\EventBundle\Entity\External;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Nicotec\EventBundle\Entity\Inscription;
use Doctrine\ORM\Mapping as ORM;

/**
 * @deprecated
 * Trait NtEventInscriptionMTM
 * @package Nicotec\EventBundle\Entity\External
 */
trait NtEventInscriptionMTM
{
    #[ORM\ManyToMany(targetEntity: Inscription::class)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    protected Collection $ntEmInscriptions;

    /**
     * @return Collection|Inscription[]
     */
    public function getNtEmInscriptions(): Collection|array
    {
        return $this->ntEmInscriptions;
    }

    public function addNtEmInscription(Inscription $ntEmInscription): self
    {
        if (!$this->ntEmInscriptions->contains($ntEmInscription)) {
            $this->ntEmInscriptions[] = $ntEmInscription;
        }

        return $this;
    }

    public function removeNtEmInscription(Inscription $ntEmInscription): self
    {
        if ($this->ntEmInscriptions->contains($ntEmInscription)) {
            $this->ntEmInscriptions->removeElement($ntEmInscription);
        }

        return $this;
    }
}
