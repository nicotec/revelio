<?php

namespace Nicotec\DedupeBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Nicotec\DedupeBundle\Repository\ProfileRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntdeProfile')]
#[ORM\Table(name: 'ntde_profile')]
#[ORM\Entity(repositoryClass: ProfileRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Profile
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $slug = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $modelName = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $queryName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $firstAttributes = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $lastAttributes = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $percentSimilar = 0;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $percentResultAuthorize = 0;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $timeReference = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $timeSimilarity = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $timeResult = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $memoryUsage = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $dataConfig = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $statPercentIndex = 0;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $statPercentDetect = 0;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $statPercentPostDetect = 0;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $statPercentFusion = 0;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $created = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $updated = null;

    #[ORM\OneToMany(mappedBy: 'profile', targetEntity: 'Fusion')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    protected ?Collection $fusions = null;

    public function __construct()
    {
        $this->fusions = new ArrayCollection();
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    /*
     * @todo donner un nom à la requête enregistrée
     */
    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getModelName(): ?string
    {
        return $this->modelName;
    }

    public function setModelName(?string $modelName): self
    {
        $this->modelName = $modelName;

        return $this;
    }

    public function getQueryName(): ?string
    {
        return $this->queryName;
    }

    public function setQueryName(?string $queryName): self
    {
        $this->queryName = $queryName;

        return $this;
    }

    public function getFirstAttributes(): ?string
    {
        return $this->firstAttributes;
    }

    public function setFirstAttributes(?string $firstAttributes): self
    {
        $this->firstAttributes = $firstAttributes;

        return $this;
    }

    public function getLastAttributes(): ?string
    {
        return $this->lastAttributes;
    }

    public function setLastAttributes(?string $lastAttributes): self
    {
        $this->lastAttributes = $lastAttributes;

        return $this;
    }

    public function getPercentSimilar(): ?float
    {
        return $this->percentSimilar;
    }

    public function setPercentSimilar(?float $percentSimilar): self
    {
        $this->percentSimilar = $percentSimilar;

        return $this;
    }

    public function getPercentResultAuthorize(): ?float
    {
        return $this->percentResultAuthorize;
    }

    public function setPercentResultAuthorize(?float $percentResultAuthorize): self
    {
        $this->percentResultAuthorize = $percentResultAuthorize;

        return $this;
    }

    public function getTimeReference(): ?string
    {
        return $this->timeReference;
    }

    public function setTimeReference(?string $timeReference): self
    {
        $this->timeReference = $timeReference;

        return $this;
    }

    public function getTimeSimilarity(): ?string
    {
        return $this->timeSimilarity;
    }

    public function setTimeSimilarity(?string $timeSimilarity): self
    {
        $this->timeSimilarity = $timeSimilarity;

        return $this;
    }

    public function getTimeResult(): ?string
    {
        return $this->timeResult;
    }

    public function setTimeResult(?string $timeResult): self
    {
        $this->timeResult = $timeResult;

        return $this;
    }

    public function getMemoryUsage(): ?string
    {
        return $this->memoryUsage;
    }

    public function setMemoryUsage(?string $memoryUsage): self
    {
        $this->memoryUsage = $memoryUsage;

        return $this;
    }

    public function getDataConfig(): ?array
    {
        return $this->dataConfig;
    }

    public function setDataConfig(?array $dataConfig): self
    {
        $this->dataConfig = $dataConfig;

        return $this;
    }

    public function getStatPercentIndex(): ?float
    {
        return $this->statPercentIndex;
    }

    public function setStatPercentIndex(?float $statPercentIndex): self
    {
        $this->statPercentIndex = $statPercentIndex;

        return $this;
    }

    public function getStatPercentDetect(): ?float
    {
        return $this->statPercentDetect;
    }

    public function setStatPercentDetect(?float $statPercentDetect): self
    {
        $this->statPercentDetect = $statPercentDetect;

        return $this;
    }

    public function getStatPercentPostDetect(): ?float
    {
        return $this->statPercentPostDetect;
    }

    public function setStatPercentPostDetect(?float $statPercentPostDetect): self
    {
        $this->statPercentPostDetect = $statPercentPostDetect;

        return $this;
    }

    public function getStatPercentFusion(): ?float
    {
        return $this->statPercentFusion;
    }

    public function setStatPercentFusion(?float $statPercentFusion): self
    {
        $this->statPercentFusion = $statPercentFusion;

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

    /*
     * @deprecated
     * @return Collection|Fusion[]
     */
    public function getFusions(): Collection|array
    {
        return $this->fusions;
    }
}
