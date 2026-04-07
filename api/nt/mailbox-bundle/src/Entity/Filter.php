<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\FilterRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntmbFilter')]
#[ORM\Table(name: 'ntmb_filter')]
#[ORM\Entity(repositoryClass: FilterRepository::class)]
class Filter
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING)]
    protected string $name;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $fromAddress = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $toAddress = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $subject = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $word = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $wordNot = null;

    #[ORM\ManyToMany(targetEntity: 'Email', mappedBy: 'labels')]
    protected Collection $emails;

    #[ORM\ManyToOne(targetEntity: 'Email', inversedBy: 'filters')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Label $label = null;

    public function __construct()
    {
        $this->emails = new ArrayCollection();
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

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getFromAddress(): ?array
    {
        return $this->fromAddress;
    }

    public function setFromAddress(?array $fromAddress): self
    {
        $this->fromAddress = $fromAddress;

        return $this;
    }

    public function getToAddress(): ?array
    {
        return $this->toAddress;
    }

    public function setToAddress(?array $toAddress): self
    {
        $this->toAddress = $toAddress;

        return $this;
    }

    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setWord(?string $word): self
    {
        $this->word = $word;

        return $this;
    }

    public function getWord(): ?string
    {
        return $this->word;
    }

    public function setWordNot(?string $wordNot): self
    {
        $this->wordNot = $wordNot;

        return $this;
    }

    public function getWordNot(): ?string
    {
        return $this->wordNot;
    }

    public function getLabel(): ?Label
    {
        return $this->label;
    }

    public function setLabel(?Label $label): self
    {
        $this->label = $label;

        return $this;
    }
}
