<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ModelNewsletterRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    shortName: 'ntemModelNewsletter',
    normalizationContext: ['groups' => ['modelNewsletter:read']],
)]
#[ApiFilter(Filter\DateFilter::class, properties: ['updated' => 'desc'])]
#[ApiFilter(Filter\SearchFilter::class, properties: ['title' => 'ipartial'])]
#[ORM\Table(name: 'ntem_model_newsletter')]
#[ORM\Entity(repositoryClass: ModelNewsletterRepository::class)]
#[ORM\HasLifecycleCallbacks]
class ModelNewsletter
{
    #[Groups(['modelNewsletter:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $email = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $title = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isArchive = false;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\ManyToOne(targetEntity: 'ModelNewsletterType', inversedBy: 'modelNewsletters')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?ModelNewsletterType $modelNewsletterType = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\OneToMany(mappedBy: 'modelNewsletter', targetEntity: 'ModelNewsletterLang')]
    protected Collection $modelNewsletterLangs;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\OneToMany(mappedBy: 'modelNewsletter', targetEntity: 'Campaign')]
    protected Collection $campaigns;

    public function __construct()
    {
        $this->modelNewsletterLangs = new ArrayCollection();
        $this->campaigns = new ArrayCollection();
    }

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $now = new DateTime();

        $this->created = $now;
        $this->updated = $now;
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $now = new DateTime();

        $this->updated = $now;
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = trim(strtolower($email));

        return $this;
    }

    #[Groups(['modelNewsletter:read'])]
    public function getDomain(): ?string
    {
        if ($this->getEmail()) {
            return substr(strstr($this->getEmail(), '@'), 1);
        }

        return null;
    }

    #[Groups(['modelNewsletter:read'])]
    public function getEmailName(): ?string
    {
        if ($this->getEmail()) {
            return strstr($this->getEmail(), '@', true);
        }

        return null;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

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

    public function getIsArchive(): bool
    {
        return $this->isArchive;
    }

    public function setIsArchive(bool $isArchive): self
    {
        $this->isArchive = $isArchive;

        return $this;
    }

    public function getCreated(): ?DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(?DateTimeInterface $created): self
    {
        $this->created = $created;

        return $this;
    }

    public function getUpdated(): ?DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(?DateTimeInterface $updated): self
    {
        $this->updated = $updated;

        return $this;
    }

    public function getModelNewsletterType(): ?ModelNewsletterType
    {
        return $this->modelNewsletterType;
    }

    public function setModelNewsletterType(?ModelNewsletterType $modelNewsletterType): self
    {
        $this->modelNewsletterType = $modelNewsletterType;

        return $this;
    }

    /**
     * @return Collection|ModelNewsletterLang[]
     */
    public function getModelNewsletterLangs(): Collection|array
    {
        return $this->modelNewsletterLangs;
    }

    public function addModelNewsletterLang(ModelNewsletterLang $modelNewsletterLang): self
    {
        if (!$this->modelNewsletterLangs->contains($modelNewsletterLang)) {
            $this->modelNewsletterLangs[] = $modelNewsletterLang;
            $modelNewsletterLang->setModelNewsletter($this);
        }

        return $this;
    }

    public function removeModelNewsletterLang(ModelNewsletterLang $modelNewsletterLang): self
    {
        if ($this->modelNewsletterLangs->contains($modelNewsletterLang)) {
            $this->modelNewsletterLangs->removeElement($modelNewsletterLang);
            // set the owning side to null (unless already changed)
            if ($modelNewsletterLang->getModelNewsletter() === $this) {
                $modelNewsletterLang->setModelNewsletter(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Campaign[]
     */
    public function getCampaigns(): Collection|array
    {
        return $this->campaigns;
    }
}
