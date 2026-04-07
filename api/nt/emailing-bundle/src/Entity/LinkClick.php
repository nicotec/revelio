<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\LinkClickRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemLinkClick')]
#[ORM\Table(name: 'ntem_link_click')]
#[ORM\Entity(repositoryClass: LinkClickRepository::class)]
#[ORM\Index(columns: ["id_old"])]
#[ORM\HasLifecycleCallbacks]
class LinkClick
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\ManyToOne(targetEntity: 'LinkCampaignLang', inversedBy: 'linkClicks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected LinkCampaignLang $linkCampaignLang;

    #[ORM\ManyToOne(targetEntity: 'Recipient', inversedBy: 'linkClicks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Recipient $recipient;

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

    public function getIdOld(): ?int
    {
        return $this->idOld;
    }

    public function setIdOld($idOld): self
    {
        $this->idOld = $idOld;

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

    public function getLinkCampaignLang(): ?LinkCampaignLang
    {
        return $this->linkCampaignLang;
    }

    public function setLinkCampaignLang(?LinkCampaignLang $linkCampaignLang): self
    {
        $this->linkCampaignLang = $linkCampaignLang;

        return $this;
    }

    public function getRecipient(): ?Recipient
    {
        return $this->recipient;
    }

    public function setRecipient(?Recipient $recipient): self
    {
        $this->recipient = $recipient;

        return $this;
    }
}
