<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Entity\User;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Repository\MachineLearningRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Security\Core\User\UserInterface;

#[ApiResource(shortName: 'ntcrmMachineLearning')]
#[ORM\Table(name: 'ntcrm_machine_learning')]
#[ORM\Entity(repositoryClass: MachineLearningRepository::class)]
#[ORM\HasLifecycleCallbacks]
class MachineLearning
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING)]
    protected string $slug = '';

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $elements = null;

    /** Max : 10 (pour limiter la remonté d'un ancien élément très utilisé mais réutilisé qu'une seule fois) */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $priority = 0;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    protected ?UserInterface $user;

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

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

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

    public function getElements(): ?array
    {
        return $this->elements;
    }

    public function getElementsFlip(): ?array
    {
        if (is_array($this->elements)) {
            return array_flip($this->elements);
        }

        return null;
    }

    public function setElements(?array $elements): self
    {
        $this->elements = $elements;

        return $this;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function setPriority($priority): self
    {
        $this->priority = $priority;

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
