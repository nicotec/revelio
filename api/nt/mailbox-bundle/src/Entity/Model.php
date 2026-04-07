<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\ModelRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntmbModel')]
#[ORM\Table(name: 'ntmb_model')]
#[ORM\Entity(repositoryClass: ModelRepository::class)]
class Model
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $subject;

    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $bodyHtml = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $bodyText = null;

    #[ORM\ManyToOne(targetEntity: 'ModelCategory', inversedBy: 'models')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?ModelCategory $modelCategory = null;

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

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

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

    public function getBodyHtml(): ?string
    {
        return $this->bodyHtml;
    }

    public function setBodyHtml(?string $bodyHtml): self
    {
        $this->bodyHtml = $bodyHtml;

        return $this;
    }

    public function getBodyText(): ?string
    {
        return $this->bodyText;
    }

    public function setBodyText(?string $bodyText): self
    {
        $this->bodyText = $bodyText;

        return $this;
    }

    public function getModelCategory(): ?ModelCategory
    {
        return $this->modelCategory;
    }

    public function setModelCategory(?ModelCategory $modelCategory): self
    {
        $this->modelCategory = $modelCategory;

        return $this;
    }
}
