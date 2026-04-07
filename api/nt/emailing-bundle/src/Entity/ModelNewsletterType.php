<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ModelNewsletterTypeRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'ntemModelNewsletterType')]
#[ORM\Table(name: 'ntem_model_newsletter_type')]
#[ORM\Entity(repositoryClass: ModelNewsletterTypeRepository::class)]
class ModelNewsletterType
{
    #[Groups(['modelNewsletter:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    private ?string $color;

    #[ORM\OneToMany(mappedBy: 'modelNewsletterType', targetEntity: 'ModelNewsletter')]
    protected Collection $modelNewsletters;

    public function __construct()
    {
        $this->modelNewsletters = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getIdOld(): ?int
    {
        return $this->idOld;
    }

    public function setIdOld($idOld): self
    {
        $this->idOld = $idOld;

        return $this;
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    /**
     * @return Collection|ModelNewsletter[]
     */
    public function getModelNewsletters(): Collection|array
    {
        return $this->modelNewsletters;
    }

    public function addModelNewsletter(ModelNewsletter $modelNewsletter): self
    {
        if (!$this->modelNewsletters->contains($modelNewsletter)) {
            $this->modelNewsletters[] = $modelNewsletter;
            $modelNewsletter->setModelNewsletterType($this);
        }

        return $this;
    }

    public function removeModelNewsletter(ModelNewsletter $modelNewsletter): self
    {
        if ($this->modelNewsletters->contains($modelNewsletter)) {
            $this->modelNewsletters->removeElement($modelNewsletter);
            // set the owning side to null (unless already changed)
            if ($modelNewsletter->getModelNewsletterType() === $this) {
                $modelNewsletter->setModelNewsletterType(null);
            }
        }

        return $this;
    }
}
