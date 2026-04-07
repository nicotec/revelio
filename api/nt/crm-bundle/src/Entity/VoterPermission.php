<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Link;
use App\Entity\User;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Repository\VoterPermissionRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'ntcrmVoterPermission')]
#[ApiResource(
    uriTemplate: '/api/ntcrm-voter-permissions/users/{id}',
    shortName: 'ntcrmVoterPermission',
    operations: [new Get()],
    uriVariables: [
        'id' => new Link(
            fromProperty: 'email',
            fromClass: User::class
        )
    ]
)]
#[ORM\Table(name: 'ntcrm_voter_permission')]
#[ORM\Entity(repositoryClass: VoterPermissionRepository::class)]
class VoterPermission
{
    #[Groups(['voterUser:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[Groups(['voterUser:read'])]
    #[ORM\Column(type: Types::STRING)]
    private string $voterName;

    #[Groups(['voterUser:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $family;

    #[Groups(['voterUser:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $category;

    #[Groups(['voterUser:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $userSlug;

    #[Groups(['voterUser:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    private bool $isGranted = false;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?UserInterface $user;

    public function getId(): string|LazyUuidFromString|null
    {
        return $this->id;
    }

    public function getVoterName(): string
    {
        return $this->voterName;
    }

    public function setVoterName(string $voterName): self
    {
        $this->voterName = $voterName;

        return $this;
    }

    public function getFamily(): ?string
    {
        return $this->family;
    }

    public function setFamily(?string $family): self
    {
        $this->family = $family;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function getUserSlug(): ?string
    {
        return $this->userSlug;
    }

    public function setUserSlug(?string $userSlug): self
    {
        $this->userSlug = $userSlug;

        return $this;
    }

    public function getIsGranted(): bool
    {
        return $this->isGranted;
    }

    public function setIsGranted(bool $isGranted): self
    {
        $this->isGranted = $isGranted;

        return $this;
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
