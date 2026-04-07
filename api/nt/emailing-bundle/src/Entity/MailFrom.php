<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\MailFromRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'ntemMailFrom')]
#[Get(security: "is_granted('PROVIDER_READ', object)")]
#[GetCollection(security: "is_granted('PROVIDER_READ', object)")]
#[Put(security: "is_granted('PROVIDER_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('PROVIDER_CREATE', object)")]
#[Delete(security: "is_granted('PROVIDER_DELETE', object)")]
#[ORM\Table(name: 'ntem_mail_from')]
#[ORM\Entity(repositoryClass: MailFromRepository::class)]
#[ORM\HasLifecycleCallbacks]
class MailFrom
{
    #[Groups(['campaign:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $email;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $imaps = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $login = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $password = null;

    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $serverEncoding = 'UTF-8';

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDefault = false;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: 'UserGroup', inversedBy: 'mailFroms')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserGroup $userGroup = null;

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

    public function setId($id): self
    {
        $this->id = $id;

        return $this;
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

    public function getImaps(): ?array
    {
        return $this->imaps;
    }

    public function setImaps(?array $imaps): self
    {
        $this->imaps = $imaps;

        return $this;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): self
    {
        $this->login = $login;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getServerEncoding(): ?string
    {
        return $this->serverEncoding;
    }

    public function setServerEncoding(?string $serverEncoding): self
    {
        $this->serverEncoding = $serverEncoding;

        return $this;
    }

    public function getIsDefault(): bool
    {
        return $this->isDefault;
    }

    public function setIsDefault(bool $isDefault): self
    {
        $this->isDefault = $isDefault;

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

    public function getUserGroup(): ?UserGroup
    {
        return $this->userGroup;
    }

    public function setUserGroup(?UserGroup $userGroup): self
    {
        $this->userGroup = $userGroup;

        return $this;
    }
}
