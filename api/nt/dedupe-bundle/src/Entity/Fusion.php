<?php

namespace Nicotec\DedupeBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\DedupeBundle\Repository\FusionRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntdeFusion')]
#[ORM\Table(name: 'ntde_fusion')]
#[ORM\Entity(repositoryClass: FusionRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Fusion
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $idModelKeep = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $modelKeepUpdated = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $idModelDelete = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $modelDeleteUpdated = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isFusionDelete = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isLock = false;

    #[ORM\Column(type: Types::STRING, unique: true, nullable: true)]
    protected ?string $lockCode = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isOk = false;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isNotOk = false;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $percent = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $updated = null;

    #[ORM\ManyToOne(targetEntity: 'Profile', inversedBy: 'fusions')]
    protected ?Profile $profile = null;

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->updated = new DateTime();
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updated = new DateTime();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getIdModelKeep(): ?string
    {
        return $this->idModelKeep;
    }

    public function setIdModelKeep(?string $idModelKeep): self
    {
        $this->idModelKeep = $idModelKeep;

        return $this;
    }

    public function getModelKeepUpdated(): ?DateTimeInterface
    {
        return $this->modelKeepUpdated;
    }

    public function setModelKeepUpdated(?DateTimeInterface $modelKeepUpdated): self
    {
        $this->modelKeepUpdated = $modelKeepUpdated;

        return $this;
    }

    public function getIdModelDelete(): ?string
    {
        return $this->idModelDelete;
    }

    public function setIdModelDelete(?string $idModelDelete): self
    {
        $this->idModelDelete = $idModelDelete;

        return $this;
    }

    public function getModelDeleteUpdated(): ?DateTimeInterface
    {
        return $this->modelDeleteUpdated;
    }

    public function setModelDeleteUpdated(?DateTimeInterface $modelDeleteUpdated): self
    {
        $this->modelDeleteUpdated = $modelDeleteUpdated;

        return $this;
    }

    public function getIsFusionDelete(): ?bool
    {
        return $this->isFusionDelete;
    }

    public function setIsFusionDelete(?bool $isFusionDelete): self
    {
        $this->isFusionDelete = $isFusionDelete;

        return $this;
    }

    public function getIsLock(): ?bool
    {
        return $this->isLock;
    }

    public function setIsLock(?bool $isLock): self
    {
        $this->isLock = $isLock;

        return $this;
    }

    public function getLockCode(): ?string
    {
        return $this->lockCode;
    }

    public function setLockCode(?string $lockCode): self
    {
        $this->lockCode = $lockCode;

        return $this;
    }

    public function getIsOk(): ?bool
    {
        return $this->isOk;
    }

    public function setIsOk(?bool $isOk): self
    {
        $this->isOk = $isOk;

        return $this;
    }

    public function getIsNotOk(): ?bool
    {
        return $this->isNotOk;
    }

    public function setIsNotOk(?bool $isNotOk): self
    {
        $this->isNotOk = $isNotOk;

        return $this;
    }

    public function getPercent(): ?int
    {
        return $this->percent;
    }

    public function setPercent(?int $percent): self
    {
        $this->percent = $percent;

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

    public function getProfile(): ?Profile
    {
        return $this->profile;
    }

    public function setProfile(?Profile $profile): self
    {
        $this->profile = $profile;

        return $this;
    }
}
