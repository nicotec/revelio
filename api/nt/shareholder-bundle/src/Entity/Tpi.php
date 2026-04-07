<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;
use Nicotec\ShareholderBundle\Entity\Group\PersonGroup;
use Nicotec\ShareholderBundle\Entity\Method\ActionHistoricalTpi;
use Nicotec\ShareholderBundle\Entity\Method\ActionShareholder;

#[ApiResource(
    shortName: 'ntshTpi',
//    normalizationContext: ['jsonld_embed_context' => true],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(PropertyFilter::class)]
#[ORM\Table(name: 'ntsh_tpi')]
#[ORM\Entity]
#[ORM\Index(fields: ['idOld'])]
#[ORM\Index(fields: ['id'])]
#[ORM\Index(fields: ['firstname'])]
#[ORM\Index(fields: ['lastname'])]
#[ORM\Index(fields: ['email'])]
#[ORM\Index(fields: ['addressStreet'])]
#[ORM\Index(fields: ['addressPlace'])]
#[ORM\Index(fields: ['addressFloorDoor'])]
#[ORM\Index(fields: ['addressBuilding'])]
#[ORM\Index(fields: ['addressCity'])]
#[ORM\Index(fields: ['addressZipcode'])]
#[ORM\Index(fields: ['comment'])]
#[ORM\HasLifecycleCallbacks]
class Tpi
{
    use MT\Uuid;
    use PersonGroup;
    use MT\PersonShareholder;
    use MT\SocialNetworkLink\SocialNetworkLink;
    use ActionShareholder;
    use ActionHistoricalTpi;
    use MT\IsEmployee;
    use MT\IsDeceased;
    use MT\CreatedUpdated;

    #[ORM\OneToMany(mappedBy: 'tpi', targetEntity: 'ActionVolume')]
    protected Collection $actionVolumes;

    public function __construct()
    {
        $this->actionVolumes = new ArrayCollection();
    }

    /**
     * @return Collection|ActionVolume[]
     */
    public function getActionVolumes(): Collection|array
    {
        return $this->actionVolumes;
    }

    public function addActionVolume(ActionVolume $actionVolume): self
    {
        if (!$this->actionVolumes->contains($actionVolume)) {
            $this->actionVolumes[] = $actionVolume;
            $actionVolume->setTpi($this);
        }

        return $this;
    }

    public function removeActionVolume(ActionVolume $actionVolume): self
    {
        if ($this->actionVolumes->contains($actionVolume)) {
            $this->actionVolumes->removeElement($actionVolume);
            // set the owning side to null (unless already changed)
            if ($actionVolume->getTpi() === $this) {
                $actionVolume->setTpi(null);
            }
        }

        return $this;
    }
}
