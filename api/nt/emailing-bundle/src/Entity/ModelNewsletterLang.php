<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ModelNewsletterLangRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'ntemModelNewsletterLang')]
#[ORM\Table(name: 'ntem_model_newsletter_lang')]
#[ORM\Entity(repositoryClass: ModelNewsletterLangRepository::class)]
#[ORM\HasLifecycleCallbacks]
class ModelNewsletterLang
{
    const EDITOR_DEFAULT = 'wysiwyg';

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $subject = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $editorType = self::EDITOR_DEFAULT;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $wysiwygHtml = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $unlayerData = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $unlayerHtml = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $rawHtml = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $textPlain = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isValid = false;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDefault = false;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $infos = null;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: 'ModelNewsletter', inversedBy: 'modelNewsletterLangs')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected ModelNewsletter $modelNewsletter;

    #[Groups(['modelNewsletter:read'])]
    #[ORM\OneToMany(mappedBy: 'modelNewsletterLang', targetEntity: 'ModelNewsletterLangAttachment')]
    protected Collection $modelNewsletterLangAttachments;

    public function __construct()
    {
        $this->modelNewsletterLangAttachments = new ArrayCollection();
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

    public function getEditorType(): ?string
    {
        return $this->editorType;
    }

    public function setEditorType(?string $editorType): self
    {
        $this->editorType = $editorType;

        return $this;
    }

    public function getWysiwygHtml(): ?string
    {
        return $this->wysiwygHtml;
    }

    public function setWysiwygHtml(?string $wysiwygHtml): self
    {
        $this->wysiwygHtml = $wysiwygHtml;

        return $this;
    }

    public function getUnlayerData(): ?array
    {
        return $this->unlayerData;
    }

    public function setUnlayerData(?array $unlayerData): self
    {
        $this->unlayerData = $unlayerData;

        return $this;
    }

    public function getUnlayerHtml(): ?string
    {
        return $this->unlayerHtml;
    }

    public function setUnlayerHtml(?string $unlayerHtml): self
    {
        $this->unlayerHtml = $unlayerHtml;

        return $this;
    }

    public function getRawHtml(): ?string
    {
        return $this->rawHtml;
    }

    public function setRawHtml(?string $rawHtml): self
    {
        $this->rawHtml = $rawHtml;

        return $this;
    }

    /** Select Editor -> HTML */
    #[Groups(['modelNewsletter:read'])]
    public function getHtmlEditorSelect(): ?string
    {
        return match ($this->getEditorType()) {
            'unlayer' => $this->getUnlayerHtml(),
            'raw' => $this->getRawHtml(),
            default => $this->getWysiwygHtml(),
        };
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

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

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

    public function getIsDefault(): bool
    {
        return $this->isDefault;
    }

    public function setIsDefault(bool $isDefault): self
    {
        $this->isDefault = $isDefault;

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

    public function getModelNewsletter(): ?ModelNewsletter
    {
        return $this->modelNewsletter;
    }

    public function setModelNewsletter(?ModelNewsletter $modelNewsletter): self
    {
        $this->modelNewsletter = $modelNewsletter;

        return $this;
    }

    /**
     * @return Collection|ModelNewsletterLangAttachment[]
     */
    public function getModelNewsletterLangAttachments(): Collection|array
    {
        return $this->modelNewsletterLangAttachments;
    }

    public function addModelNewsletterLangAttachment(ModelNewsletterLangAttachment $modelNewsletterLangAttachment): self
    {
        if (!$this->modelNewsletterLangAttachments->contains($modelNewsletterLangAttachment)) {
            $this->modelNewsletterLangAttachments[] = $modelNewsletterLangAttachment;
            $modelNewsletterLangAttachment->setModelNewsletterLang($this);
        }

        return $this;
    }

    public function removeModelNewsletterLangAttachment(ModelNewsletterLangAttachment $modelNewsletterLangAttachment): self
    {
        if ($this->modelNewsletterLangAttachments->removeElement($modelNewsletterLangAttachment)) {
            // set the owning side to null (unless already changed)
            if ($modelNewsletterLangAttachment->getModelNewsletterLang() === $this) {
                $modelNewsletterLangAttachment->setModelNewsletterLang(null);
            }
        }

        return $this;
    }
}
