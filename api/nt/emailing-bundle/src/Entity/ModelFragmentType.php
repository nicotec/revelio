<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ModelFragmentTypeRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'ntemModelFragmentType')]
#[ORM\Table(name: 'ntem_model_fragment_type')]
#[ORM\Entity(repositoryClass: ModelFragmentTypeRepository::class)]
class ModelFragmentType
{
    #[Groups(['modelNewsletter:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\OneToMany(mappedBy: 'modelFragmentType', targetEntity: 'ModelFragment')]
    protected Collection $modelFragments;

    public function __construct()
    {
        $this->modelFragments = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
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
     * @return Collection|ModelFragment[]
     */
    public function getModelFragments(): Collection|array
    {
        return $this->modelFragments;
    }

    public function addModelFragment(ModelFragment $modelFragment): self
    {
        if (!$this->modelFragments->contains($modelFragment)) {
            $this->modelFragments[] = $modelFragment;
            $modelFragment->setModelFragmentType($this);
        }

        return $this;
    }

    public function removeModelFragment(ModelFragment $modelFragment): self
    {
        if ($this->modelFragments->contains($modelFragment)) {
            $this->modelFragments->removeElement($modelFragment);
            // set the owning side to null (unless already changed)
            if ($modelFragment->getModelFragmentType() === $this) {
                $modelFragment->setModelFragmentType(null);
            }
        }

        return $this;
    }
}
