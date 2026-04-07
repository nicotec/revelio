<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\User;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Security\Core\User\UserInterface;

#[ApiResource(shortName: 'ntcrmImport')]
#[ORM\Table(name: 'ntcrm_import')]
#[ORM\Entity]
class Import
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $path = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $table = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $memories = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected bool $isImportOk = false;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $errors = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?UserInterface $user;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPath(): ?string
    {
        return $this->path;
    }

    public function setPath(?string $path): self
    {
        $this->path = $path;

        return $this;
    }

    public function getTable(): ?string
    {
        return $this->table;
    }

    public function setTable(?string $table): self
    {
        $this->table = $table;

        return $this;
    }

    public function getMemories(): ?array
    {
        return $this->memories;
    }

    public function setMemories(?array $memories): self
    {
        $this->memories = $memories;

        return $this;
    }

    public function getIsImportOk(): bool
    {
        return $this->isImportOk;
    }

    public function setIsImportOk(bool $isImportOk): self
    {
        $this->isImportOk = $isImportOk;

        return $this;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function setErrors(?array $errors): self
    {
        $this->errors = $errors;

        return $this;
    }

    public function getCreated(): DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(DateTimeInterface $created): self
    {
        $this->created = $created;

        return $this;
    }

    public function getUpdated(): DateTimeInterface
    {
        return $this->updated;
    }

    public function getUser(): ?UserInterface
    {
        return $this->user;
    }

    public function setUser(?UserInterface $user): self
    {
        $this->user = $user;

        return $this;
    }
}
