<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Nicotec\EventBundle\Repository\EventLangDocRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'nteventEventLangDoc')]
#[ORM\Table(name: 'ntevent_event_lang_doc')]
#[ORM\Entity(repositoryClass: EventLangDocRepository::class)]
class EventLangDoc
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING)]
    protected string $filename;

    #[ORM\Column(type: Types::STRING)]
    protected string $filenameCustom;

    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $extension = null;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $size = 0;

    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $docOrder = 0;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDisplay = false;

    /** @todo onDelete -> nettoyer les fichiers avec surpression (Event.EventLangDoc.Filename) */
    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'eventLangDocs')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Event $event;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): self
    {
        $this->filename = $filename;

        return $this;
    }

    public function getFilenameCustom(): string
    {
        return $this->filenameCustom;
    }

    public function setFilenameCustom(string $filenameCustom): self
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

    public function getSize(): int
    {
        return $this->size;
    }

    public function setSize(int $size): self
    {
        $this->size = $size;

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

    public function getDocOrder(): int
    {
        return $this->docOrder;
    }

    public function setDocOrder(int $docOrder): self
    {
        $this->docOrder = $docOrder;

        return $this;
    }

    public function getIsDisplay(): bool
    {
        return $this->isDisplay;
    }

    public function setIsDisplay(bool $isDisplay): self
    {
        $this->isDisplay = $isDisplay;

        return $this;
    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function setEvent(Event $event): self
    {
        $this->event = $event;

        return $this;
    }
}
