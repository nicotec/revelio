<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\SpamRuleRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntmbSpamRule')]
#[ORM\Table(name: 'ntmb_spam_rule')]
#[ORM\Entity(repositoryClass: SpamRuleRepository::class)]
class SpamRule
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $address = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $termSubject = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $termContent = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isSpam = false;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $params = null;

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

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function getTermSubject(): ?string
    {
        return $this->termSubject;
    }

    public function setTermSubject(?string $termSubject): self
    {
        $this->termSubject = $termSubject;

        return $this;
    }

    public function getTermContent(): ?string
    {
        return $this->termContent;
    }

    public function setTermContent(?string $termContent): self
    {
        $this->termContent = $termContent;

        return $this;
    }

    public function getIsSpam(): bool
    {
        return $this->isSpam;
    }

    public function setIsSpam(bool $isSpam): self
    {
        $this->isSpam = $isSpam;

        return $this;
    }

    public function getParams(): ?array
    {
        return $this->params;
    }

    public function setParams(?array $params): self
    {
        $this->params = $params;

        return $this;
    }
}
