<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ProviderRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemProvider')]
#[Get(security: "is_granted('PROVIDER_READ', object)")]
#[GetCollection(security: "is_granted('PROVIDER_READ', object)")]
#[Put(security: "is_granted('PROVIDER_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('PROVIDER_CREATE', object)")]
#[Delete(security: "is_granted('PROVIDER_DELETE', object)")]
#[ORM\Table(name: 'ntem_provider')]
#[ORM\Entity(repositoryClass: ProviderRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Provider
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING)]
    protected string $name;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $extensions = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isLock = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isActive = false;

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
        $this->name = trim(strtolower($name));

        return $this;
    }

    public function getExtensions(): ?array
    {
        return $this->extensions;
    }

    public function setExtensions(?array $extensions): self
    {
        $this->extensions = $extensions;

        return $this;
    }

    public function isLock(): bool
    {
        return $this->isLock;
    }

    public function setIsLock(bool $isLock): self
    {
        $this->isLock = $isLock;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }
}
