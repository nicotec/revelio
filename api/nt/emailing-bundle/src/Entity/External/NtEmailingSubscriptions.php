<?php

namespace Nicotec\EmailingBundle\Entity\External;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Doctrine\Orm\Filter;
use Doctrine\Common\Collections\Collection;
use Nicotec\EmailingBundle\Entity\Subscription;
use Doctrine\ORM\Mapping as ORM;

trait NtEmailingSubscriptions
{
    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\ManyToMany(targetEntity: Subscription::class)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    private Collection $ntEmSubscriptions;

    /**
     * @return Collection|Subscription[]
     */
    public function getNtEmSubscriptions(): Collection|array
    {
        return $this->ntEmSubscriptions;
    }

    public function addNtEmSubscription(Subscription $ntEmSubscription): self
    {
        if (!$this->ntEmSubscriptions->contains($ntEmSubscription)) {
            $this->ntEmSubscriptions[] = $ntEmSubscription;
        }

        return $this;
    }

    public function removeNtEmSubscription(Subscription $ntEmSubscription): self
    {
        if ($this->ntEmSubscriptions->contains($ntEmSubscription)) {
            $this->ntEmSubscriptions->removeElement($ntEmSubscription);
        }

        return $this;
    }
}
