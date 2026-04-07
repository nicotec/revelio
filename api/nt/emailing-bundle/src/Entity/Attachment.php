<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\AttachmentRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\String\ByteString;

#[ApiResource(shortName: 'ntemAttachment')]
#[Get(security: "is_granted('CAMPAIGN_READ', object)")]
#[GetCollection(security: "is_granted('CAMPAIGN_READ', object)")]
#[Put(security: "is_granted('CAMPAIGN_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('CAMPAIGN_CREATE', object)")]
#[Delete(security: "is_granted('CAMPAIGN_DELETE', object)")]
#[ORM\Table(name: 'ntem_attachment')]
#[ORM\Entity(repositoryClass: AttachmentRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Attachment
{
    const DIR = 'attachments';

    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $filename = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $filenameCustom = null;

    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $extension = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $size = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isVirus = false;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: 'CampaignLang', inversedBy: 'attachments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected ?CampaignLang $campaignLang = null;

    public function __clone()
    {
        $this->id = null;

        $this->prePersist();
    }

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

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(?string $filename): self
    {
        $this->filename = $filename;

        return $this;
    }

    public function getFilenameCustom(): ?string
    {
        return $this->filenameCustom;
    }

    public function setFilenameCustom(?string $filenameCustom): self
    {
        $this->filenameCustom = $filenameCustom;

        return $this;
    }

    public function generateFilenameCustom(): self
    {
        if (!$this->filenameCustom) {
            $this->filenameCustom = ByteString::fromRandom(10);
        }

        return $this;
    }

    public function getExtension(): ?string
    {
        return $this->extension;
    }

    public function setExtension(?string $extension): self
    {
        $this->extension = $extension;

        return $this;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(?int $size): self
    {
        $this->size = $size;

        return $this;
    }

    public function getIsVirus(): bool
    {
        return $this->isVirus;
    }

    public function setIsVirus(bool $isVirus): self
    {
        $this->isVirus = $isVirus;

        return $this;
    }

    public function getCreated(): ?DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(?DateTimeInterface $created): self
    {
        $this->created = $created;

        return $this;
    }

    public function getUpdated(): ?DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(?DateTimeInterface $updated): self
    {
        $this->updated = $updated;

        return $this;
    }

    public function getCampaignLang(): ?CampaignLang
    {
        return $this->campaignLang;
    }

    public function setCampaignLang(?CampaignLang $campaignLang): self
    {
        $this->campaignLang = $campaignLang;

        return $this;
    }
}
