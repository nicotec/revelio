<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\LinkTypeRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemLinkType')]
#[ORM\Table(name: 'ntem_link_type')]
#[ORM\Entity(repositoryClass: LinkTypeRepository::class)]
class LinkType
{
    const CODE_PREVIEW = 'preview';
    const CODE_UNSUBSCRIBE = 'unsubscribe';
    const CODE_LINK = 'link';
    const CODE_REPLACE = 'replace';
    const CODE_MAILTO = 'mailto';
    const CODE_NULL = 'null';

    const CODE_DEFAULTS = [
        self::CODE_PREVIEW,
        self::CODE_UNSUBSCRIBE,
        self::CODE_LINK,
        self::CODE_REPLACE,
        self::CODE_MAILTO,
        self::CODE_NULL,
    ];

    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, unique: true)]
    protected ?string $code = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'linkType', targetEntity: 'LinkCampaignLang')]
    protected Collection $linkCampaignLangs;

    public function __construct()
    {
        $this->linkCampaignLangs = new ArrayCollection();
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): self
    {
        $this->code = $code;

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

    /**
     * @return Collection|LinkCampaignLang[]
     */
    public function getLinkCampaignLangs(): Collection|array
    {
        return $this->linkCampaignLangs;
    }

    public function addLinkCampaignLang(LinkCampaignLang $linkCampaignLang): self
    {
        if (!$this->linkCampaignLangs->contains($linkCampaignLang)) {
            $this->linkCampaignLangs[] = $linkCampaignLang;
            $linkCampaignLang->setLinkType($this);
        }

        return $this;
    }

    public function removeLinkCampaignLang(LinkCampaignLang $linkCampaignLang): self
    {
        if ($this->linkCampaignLangs->contains($linkCampaignLang)) {
            $this->linkCampaignLangs->removeElement($linkCampaignLang);
            // set the owning side to null (unless already changed)
            if ($linkCampaignLang->getLinkType() === $this) {
                $linkCampaignLang->setLinkType(null);
            }
        }

        return $this;
    }
}
