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
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\CampaignLangRepository;
use Nicotec\EmailingBundle\State\CampaignLangProcessor;
use Nicotec\EmailingBundle\Util\RandomizerEngine;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    shortName: 'ntemCampaignLang',
//    operations: [new Post()],
//    normalizationContext: ['groups' => ['campaignLang:read']],
    processor: CampaignLangProcessor::class, //????
)]
//#[Post(processor: CampaignLangProcessor::class)]
#[Get(security: "is_granted('CAMPAIGN_READ', object)")]
#[GetCollection(security: "is_granted('CAMPAIGN_READ', object)")]
#[Put(security: "is_granted('CAMPAIGN_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('CAMPAIGN_CREATE', object)")]
#[Delete(security: "is_granted('CAMPAIGN_DELETE', object)")]
#[ORM\Table(name: 'ntem_campaign_lang')]
#[ORM\Entity(repositoryClass: CampaignLangRepository::class)]
#[ORM\HasLifecycleCallbacks]
//#[ORM\EntityListeners(['Nicotec\EmailingBundle\EventListener\CampaignLangOrmEvent'])]
class CampaignLang
{
    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::STRING, unique: true, nullable: true)]
    protected ?string $slug = null;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::TEXT)]
    protected string $subject;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::STRING, length: 3)]
    protected string $language;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isLanguageDefault = false;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $textHtmlOrigin = null;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $textHtml = null;

    #[Groups(['campaignLang:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $textPlainOrigin = null;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $textPlain = null;

    #[Groups(['campaignLang:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $infos = null;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isValid = false;

    #[Groups(['campaignLang:read', 'campaign:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $errors = null;

    #[Groups(['campaignLang:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['campaignLang:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\OneToMany(mappedBy: 'campaignLang', targetEntity: 'Image', orphanRemoval: true)]
    protected Collection $images;

    #[Groups(['campaignLang:read'])]
    #[ORM\ManyToOne(targetEntity: 'Campaign', inversedBy: 'campaignLangs')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Campaign $campaign;

    #[ORM\OneToMany(mappedBy: 'campaignLang', targetEntity: 'LinkCampaignLang', orphanRemoval: true)]
    protected Collection $linkCampaignLangs;

    #[ORM\OneToMany(mappedBy: 'campaignLang', targetEntity: 'Attachment', orphanRemoval: true)]
    protected Collection $attachments;

    public function __construct()
    {
        $this->images = new ArrayCollection();
        $this->linkCampaignLangs = new ArrayCollection();
        $this->attachments = new ArrayCollection();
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
        $this->updated = $now;

        $this->slug = RandomizerEngine::getSlug();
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

    public function setIdOld(?int $idOld): self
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

    public function getIsLanguageDefault(): bool
    {
        return $this->isLanguageDefault;
    }

    public function setIsLanguageDefault(bool $isLanguageDefault): self
    {
        $this->isLanguageDefault = $isLanguageDefault;

        return $this;
    }

    public function getTextHtmlOrigin(): ?string
    {
        return $this->textHtmlOrigin;
    }

    public function setTextHtmlOrigin(?string $textHtmlOrigin): self
    {
        $this->textHtmlOrigin = $textHtmlOrigin;

        return $this;
    }

    public function getTextHtml(): ?string
    {
        return $this->textHtml;
    }

    public function setTextHtml(?string $textHtml): self
    {
        $this->textHtml = $textHtml;

        return $this;
    }

    public function getTextPlainOrigin(): ?string
    {
        return $this->textPlainOrigin;
    }

    public function setTextPlainOrigin(?string $textPlainOrigin): self
    {
        $this->textPlainOrigin = $textPlainOrigin;

        return $this;
    }

    public function getTextPlain(): ?string
    {
        return $this->textPlain;
    }

    public function setTextPlain(?string $textPlain): self
    {
        $this->textPlain = $textPlain;

        return $this;
    }

    public function getInfos(): ?array
    {
        return $this->infos;
    }

    public function setInfos(?array $infos): self
    {
        $this->infos = $infos;

        return $this;
    }

    public function getIsValid(): bool
    {
        return $this->isValid;
    }

    public function setIsValid(bool $isValid): self
    {
        $this->isValid = $isValid;

        return $this;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function setErrors(?array $errors): self
    {
        $this->errors = $errors;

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

    /**
     * @return Collection|Image[]
     */
    public function getImages(): Collection|array
    {
        return $this->images;
    }

    public function addImage(Image $image): self
    {
        if (!$this->images->contains($image)) {
            $this->images[] = $image;
            $image->setCampaignLang($this);
        }

        return $this;
    }

    public function removeImage(Image $image): self
    {
        if ($this->images->contains($image)) {
            $this->images->removeElement($image);
            // set the owning side to null (unless already changed)
            if ($image->getCampaignLang() === $this) {
                $image->setCampaignLang(null);
            }
        }

        return $this;
    }

    public function getCampaign(): ?Campaign
    {
        return $this->campaign;
    }

    public function setCampaign(?Campaign $campaign): self
    {
        $this->campaign = $campaign;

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
            $linkCampaignLang->setCampaignLang($this);
        }

        return $this;
    }

    public function removeLinkCampaignLang(LinkCampaignLang $linkCampaignLang): self
    {
        if ($this->linkCampaignLangs->contains($linkCampaignLang)) {
            $this->linkCampaignLangs->removeElement($linkCampaignLang);
            // set the owning side to null (unless already changed)
            if ($linkCampaignLang->getCampaignLang() === $this) {
                $linkCampaignLang->setCampaignLang(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Attachment[]
     */
    public function getAttachments(): Collection|array
    {
        return $this->attachments;
    }

    public function addAttachment(Attachment $attachment): self
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments[] = $attachment;
            $attachment->setCampaignLang($this);
        }

        return $this;
    }

    public function removeAttachment(Attachment $attachment): self
    {
        if ($this->attachments->contains($attachment)) {
            $this->attachments->removeElement($attachment);
            // set the owning side to null (unless already changed)
            if ($attachment->getCampaignLang() === $this) {
                $attachment->setCampaignLang(null);
            }
        }

        return $this;
    }
}
