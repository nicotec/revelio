<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\SignatureRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntmbSignature')]
#[ORM\Table(name: 'ntmb_signature')]
#[ORM\Entity(repositoryClass: SignatureRepository::class)]
class Signature
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $content = null;

    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[ORM\ManyToOne(targetEntity: 'Account', inversedBy: 'signatures')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected ?Account $account;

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

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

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
