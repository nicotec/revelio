<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;

#[ApiResource(
    shortName: 'ntshCivility',
//    normalizationContext: ['jsonld_embed_context' => true],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ORM\Table(name: 'ntsh_civility')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Civility
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;

    #[ORM\Column(type: Types::STRING)]
    protected ?string $name = null;

    #[ORM\ManyToMany(targetEntity: 'CivilityGroup')]
    protected Collection $civilityGroups;

    public function __construct()
    {
        $this->civilityGroups = new ArrayCollection();
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection|CivilityGroup[]
     */
    public function getCivilityGroups(): Collection|array
    {
        return $this->civilityGroups;
    }

    public function addCivilityGroup(CivilityGroup $civilityGroup): self
    {
        if (!$this->civilityGroups->contains($civilityGroup)) {
            $this->civilityGroups[] = $civilityGroup;
        }

        return $this;
    }

    public function removeCivilityGroup(CivilityGroup $civilityGroup): self
    {
        if ($this->civilityGroups->contains($civilityGroup)) {
            $this->civilityGroups->removeElement($civilityGroup);
        }

        return $this;
    }
}
