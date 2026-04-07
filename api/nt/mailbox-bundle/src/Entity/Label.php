<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\LabelRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    normalizationContext: ['groups' => ['label:preview']],
    shortName: 'ntmbLabel',
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(BooleanFilter::class, properties: ['isTrash'])]
#[ApiFilter(OrderFilter::class, properties: ['name' => "asc"])]
#[ORM\Table(name: 'ntmb_label')]
#[ORM\Entity(repositoryClass: LabelRepository::class)]
class Label
{
    #[Groups(['label:preview', 'email:preview', 'email:view'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['label:preview', 'email:preview', 'email:view'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $name;

    #[Groups(['label:preview', 'email:preview'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $description = null;

    #[Groups(['label:preview', 'email:preview', 'email:view'])]
    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    protected ?string $color = null;

    #[Groups(['label:preview', 'email:preview'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTrash = false;

    #[ORM\ManyToMany(targetEntity: 'Email', mappedBy: 'labels')]
    protected Collection $emails;

    #[ORM\OneToMany(mappedBy: 'label', targetEntity: 'Filter')]
    protected Collection $filters;

    #[ORM\ManyToOne(targetEntity: 'Account', inversedBy: 'labels')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Account $account = null;

    public function __construct()
    {
        $this->emails = new ArrayCollection();
        $this->filters = new ArrayCollection();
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

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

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

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    public function getIsTrash(): bool
    {
        return $this->isTrash;
    }

    public function setIsTrash(bool $isTrash): self
    {
        $this->isTrash = $isTrash;

        return $this;
    }

    /**
     * @return Collection|Email[]
     */
    public function getEmails(): Collection|array
    {
        return $this->emails;
    }

    public function addEmail(Email $email): self
    {
        if (!$this->emails->contains($email)) {
            $this->emails[] = $email;
            $email->addLabel($this);
        }

        return $this;
    }

    public function removeEmail(Email $email): self
    {
        if ($this->emails->contains($email)) {
            $this->emails->removeElement($email);
            $email->removeLabel($this);
        }

        return $this;
    }

    /**
     * @return Collection|Filter[]
     */
    public function getFilters(): Collection|array
    {
        return $this->filters;
    }

    public function addFilter(Filter $filter): self
    {
        if (!$this->filters->contains($filter)) {
            $this->filters[] = $filter;
            $filter->setLabel($this);
        }

        return $this;
    }

    public function removeFilter(Filter $filter): self
    {
        if ($this->filters->contains($filter)) {
            $this->filters->removeElement($filter);
            // set the owning side to null (unless already changed)
            if ($filter->getLabel() === $this) {
                $filter->setLabel(null);
            }
        }

        return $this;
    }

    public function getAccount(): ?Account
    {
        return $this->account;
    }

    public function setAccount(?Account $account): self
    {
        $this->account = $account;

        return $this;
    }
}
