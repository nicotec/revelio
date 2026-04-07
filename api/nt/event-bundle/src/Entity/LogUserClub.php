<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'nteventLogUserClub')]
#[ORM\Table(name: 'ntevent_log_user_club')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class LogUserClub
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING)]
    protected string $code;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $contexts = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\ManyToOne(targetEntity: UserClub::class, inversedBy: 'logUserClubs')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserClub $userClub = null;

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $now = new DateTime();

        $this->created = $now;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): self
    {
        $this->code = $code;

        return $this;
    }

    public function getContexts(): ?array
    {
        return $this->contexts;
    }

    public function setContexts(?array $contexts): self
    {
        $this->contexts = $contexts;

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

    public function getUserClub(): ?UserClub
    {
        return $this->userClub;
    }

    public function setUserClub(?UserClub $userClub): self
    {
        $this->userClub = $userClub;

        return $this;
    }
}
