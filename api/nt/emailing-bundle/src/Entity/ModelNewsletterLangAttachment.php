<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Nicotec\EmailingBundle\Repository\ModelNewsletterLangAttachmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemModelNewsletterLangAttachment')]
#[ORM\Table(name: 'ntem_model_newsletter_lang_attachment')]
#[ORM\Entity(repositoryClass: ModelNewsletterLangAttachmentRepository::class)]
class ModelNewsletterLangAttachment
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $filename = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $filenameCustom = null;

    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $extension = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $size = null;

    #[ORM\ManyToOne(targetEntity: 'ModelNewsletterLang', inversedBy: 'modelNewsletterLangAttachments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected ModelNewsletterLang $modelNewsletterLang;

    public function getId(): ?string
    {
        return $this->id;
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

    public function getModelNewsletterLang(): ?ModelNewsletterLang
    {
        return $this->modelNewsletterLang;
    }

    public function setModelNewsletterLang(?ModelNewsletterLang $modelNewsletterLang): self
    {
        $this->modelNewsletterLang = $modelNewsletterLang;

        return $this;
    }
}
