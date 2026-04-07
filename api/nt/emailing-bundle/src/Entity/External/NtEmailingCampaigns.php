<?php

namespace Nicotec\EmailingBundle\Entity\External;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Entity\Campaign;

trait NtEmailingCampaigns
{
    abstract public function getEmail(): ?string;

    abstract public function getLanguage(): ?string;

    abstract public function getFirstname(): ?string;

    abstract public function getLastname(): ?string;

    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\ManyToMany(targetEntity: Campaign::class)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    private Collection $ntEmCampaigns;

    /**
     * @return Collection|Campaign[]
     */
    public function getNtEmCampaigns(): Collection|array
    {
        return $this->ntEmCampaigns;
    }

    public function addNtEmCampaign(Campaign $ntEmCampaign): self
    {
        if (!$this->ntEmCampaigns->contains($ntEmCampaign)) {
            $this->ntEmCampaigns[] = $ntEmCampaign;
        }

        return $this;
    }

    public function removeNtEmCampaign(Campaign $ntEmCampaign): self
    {
        if ($this->ntEmCampaigns->contains($ntEmCampaign)) {
            $this->ntEmCampaigns->removeElement($ntEmCampaign);
        }

        return $this;
    }
}
