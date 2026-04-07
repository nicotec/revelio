<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\LinkCampaignLangRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemLinkCampaignLang')]
#[ORM\Table(name: 'ntem_link_campaign_lang')]
#[ORM\Entity(repositoryClass: LinkCampaignLangRepository::class)]
#[ORM\HasLifecycleCallbacks]
class LinkCampaignLang
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, unique: true, nullable: true)]
    protected ?string $slug = null;

    #[ORM\Column(type: Types::TEXT)]
    protected string $urlOrigin;

    #[ORM\Column(type: Types::INTEGER)]
    protected bool $isHttpError = false;

    #[ORM\Column(type: Types::INTEGER)]
    protected bool $num;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\ManyToOne(targetEntity: 'CampaignLang', inversedBy: 'linkCampaignLangs')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected CampaignLang $campaignLang;

    #[ORM\ManyToOne(targetEntity: 'LinkType', inversedBy: 'linkCampaignLangs')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?LinkType $linkType;

    #[ORM\OneToMany(mappedBy: 'linkCampaignLang', targetEntity: 'LinkClick', orphanRemoval: true)]
    protected Collection $linkClicks;

    public function __construct()
    {
        $this->linkClicks = new ArrayCollection();
    }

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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getUrlOrigin(): ?string
    {
        return $this->urlOrigin;
    }

    public function setUrlOrigin(?string $urlOrigin): self
    {
        $this->urlOrigin = $urlOrigin;

        return $this;
    }

    public function getIsHttpError(): ?bool
    {
        return $this->isHttpError;
    }

    public function setIsHttpError(?bool $isHttpError): self
    {
        $this->isHttpError = $isHttpError;

        return $this;
    }

    public function getNum(): ?int
    {
        return $this->num;
    }

    public function setNum(?int $num): self
    {
        $this->num = $num;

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

    public function getCampaignLang(): ?CampaignLang
    {
        return $this->campaignLang;
    }

    public function setCampaignLang(?CampaignLang $campaignLang): self
    {
        $this->campaignLang = $campaignLang;

        return $this;
    }

    public function getLinkType(): ?LinkType
    {
        return $this->linkType;
    }

    public function setLinkType(?LinkType $linkType): self
    {
        $this->linkType = $linkType;

        return $this;
    }

    /**
     * @return Collection|LinkClick[]
     */
    public function getLinkClicks(): Collection|array
    {
        return $this->linkClicks;
    }

    public function addLinkClick(LinkClick $linkClick): self
    {
        if (!$this->linkClicks->contains($linkClick)) {
            $this->linkClicks[] = $linkClick;
            $linkClick->setLinkCampaignLang($this);
        }

        return $this;
    }

    public function removeLinkClick(LinkClick $linkClick): self
    {
        if ($this->linkClicks->contains($linkClick)) {
            $this->linkClicks->removeElement($linkClick);
            // set the owning side to null (unless already changed)
            if ($linkClick->getLinkCampaignLang() === $this) {
                $linkClick->setLinkCampaignLang(null);
            }
        }

        return $this;
    }
}
