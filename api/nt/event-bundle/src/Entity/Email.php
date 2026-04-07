<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Nicotec\EventBundle\Repository\EmailRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    shortName: 'nteventEmail',
    normalizationContext: ['skip_null_values' => false, 'groups' => ['email:read']],
)]
#[ORM\Table(name: 'ntevent_email')]
#[ORM\Entity(repositoryClass: EmailRepository::class)]
class Email
{
    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::STRING, length: 3)]
    protected string $language;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::TEXT)]
    protected string $subject;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $wysiwygHtml = null;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $unlayerData = null;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true/*, options: ['collation' => 'utf8mb4_unicode_ci']*/)]
    protected ?string $unlayerHtml = null;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $textPlain = null;

    #[Groups(['email:read', 'email_type:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isValid = false;

    #[Groups(['email:read'])]
    #[ORM\ManyToOne(targetEntity: EmailType::class, inversedBy: 'emails')]
    #[ORM\JoinColumn(nullable: false)]
    protected EmailType $emailType;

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

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function setLanguage(string $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): self
    {
        $this->subject = $subject;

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

    public function getTextPlain(): ?string
    {
        return $this->textPlain;
    }

    public function setTextPlain(?string $textPlain): self
    {
        $this->textPlain = $textPlain;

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

    public function getEmailType(): EmailType
    {
        return $this->emailType;
    }

    public function setEmailType(EmailType $emailType): self
    {
        $this->emailType = $emailType;

        return $this;
    }
}
