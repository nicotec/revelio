<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(
    shortName: 'nteventEmailHisto',
)]
#[ORM\Table(name: 'ntevent_email_histo')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class EmailHisto
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::TEXT)]
    protected string $subject;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\ManyToOne(targetEntity: UserClub::class, inversedBy: 'persons')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected UserClub $userClub;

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

    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): self
    {
        $this->subject = $subject;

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

    public function getUserClub(): UserClub
    {
        return $this->userClub;
    }

    public function setUserClub(UserClub $userClub): self
    {
        $this->userClub = $userClub;

        return $this;
    }
}
