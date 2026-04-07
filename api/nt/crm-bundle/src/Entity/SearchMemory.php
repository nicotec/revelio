<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Entity\User;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Repository\SearchMemoryRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Security\Core\User\UserInterface;

#[ApiResource(shortName: 'ntcrmSearchMemory')]
#[ApiFilter(OrderFilter::class, properties: ['updated'])]
#[ApiFilter(SearchFilter::class, properties: ['user', 'type', 'entityName'])]
#[ORM\Table(name: 'ntcrm_search_memory')]
#[ORM\Entity(repositoryClass: SearchMemoryRepository::class)]
#[ORM\HasLifecycleCallbacks]
class SearchMemory
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $className = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $resource = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $memories = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $dql = null;

    /** Max : 10 (pour limiter la remonté d'un ancien élément très utilisé mais réutilisé qu'une seule fois) */
    #[ORM\Column(type: Types::INTEGER)]
    private int $priority = 0;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbResult = 0;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?UserInterface $user;

    #[ORM\ManyToOne(targetEntity: FormConf::class/*, inversedBy: 'searchConfs'*/)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?FormConf $formConf = null;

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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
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

    public function getClassName(): ?string
    {
        return $this->className;
    }

    public function setClassName(?string $className): self
    {
        $this->className = $className;

        return $this;
    }

    public function getResource(): ?string
    {
        return $this->resource;
    }

    public function setResource(?string $resource): self
    {
        $this->resource = $resource;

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

    public function getDql(): ?string
    {
        return $this->dql;
    }

    public function setDql(?string $dql): self
    {
        $this->dql = $dql;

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

    public function getNbResult(): ?int
    {
        return $this->nbResult;
    }

    public function setNbResult(?int $nbResult): self
    {
        $this->nbResult = $nbResult;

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

    public function setUpdated(DateTimeInterface $updated): self
    {
        $this->updated = $updated;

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

    public function getFormConf(): ?FormConf
    {
        return $this->formConf;
    }

    public function setFormConf(?FormConf $formConf): self
    {
        $this->formConf = $formConf;

        return $this;
    }
}
