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
use Nicotec\EmailingBundle\EmailMarketing\List\InternalEmailMarketing;
use Nicotec\EmailingBundle\Repository\DomainRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'ntemDomain')]
#[Get(security: "is_granted('DOMAIN_READ', object)")]
#[GetCollection(security: "is_granted('DOMAIN_READ', object)")]
#[Put(security: "is_granted('DOMAIN_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('DOMAIN_CREATE', object)")]
#[Delete(security: "is_granted('DOMAIN_DELETE', object)")]
#[ORM\Table(name: 'ntem_domain')]
#[ORM\Entity(repositoryClass: DomainRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Domain
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    #[Groups(['campaign:read'])]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $name;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $prefixEmails = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailMarketingName = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $internalSpf = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $internalDkimName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $internalDkimPublic = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $internalDkimPrivate = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $internalDmark = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isInternalSpfValid = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isInternalDkimValid = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isInternalDmarkValid = false;

//    #[ORM\Column(type: Types::BOOLEAN)]
//    protected bool $isInternalValid = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailMarketingApiKey = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailMarketingSpf = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $emailMarketingDkim = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailMarketingDkimName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $emailMarketingDmark = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailMarketingSmtpUsername = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailMarketingSmtpPassword = null;

    #[ORM\Column(type: Types::INTEGER, length: 4, nullable: true)]
    protected ?int $emailMarketingSmtpPort = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isEmailMarketingSpfValid = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isEmailMarketingDkimValid = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isEmailMarketingDmarkValid = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isEmailMarketingValid = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isActive = false;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateLastImportBounce = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $createdDist = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: 'UserGroup', inversedBy: 'domains')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserGroup $userGroup = null;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getPrefixEmails(): ?array
    {
        return $this->prefixEmails;
    }

    public function setPrefixEmails(?array $prefixEmails): self
    {
        $this->prefixEmails = $prefixEmails;

        return $this;
    }

    public function getEmailMarketingName(): ?string
    {
        return $this->emailMarketingName;
    }

    public function setEmailMarketingName(?string $emailMarketingName): self
    {
        $this->emailMarketingName = $emailMarketingName;

        return $this;
    }

    public function getInternalSpf(): ?string
    {
        return $this->internalSpf;
    }

    public function setInternalSpf(?string $internalSpf): self
    {
        $this->internalSpf = $internalSpf;

        return $this;
    }

    public function getInternalDkimName(): ?string
    {
        return $this->internalDkimName;
    }

    public function setInternalDkimName(?string $internalDkimName): self
    {
        $this->internalDkimName = $internalDkimName;

        return $this;
    }

    public function getInternalDkimPublic(): ?string
    {
        return $this->internalDkimPublic;
    }

    public function setInternalDkimPublic(?string $internalDkimPublic): self
    {
        $this->internalDkimPublic = $internalDkimPublic;

        return $this;
    }

    public function getInternalDkimPrivate(): ?string
    {
        return $this->internalDkimPrivate;
    }

    public function getInternalDkimPrivateKey(): ?string
    {
        return preg_replace(['/-----BEGIN RSA PRIVATE KEY-----/', '/-----END RSA PRIVATE KEY-----/', "/\r|\n/"], "", $this->internalDkimPrivate);
    }

    public function setInternalDkimPrivate(?string $internalDkimPrivate): self
    {
        $this->internalDkimPrivate = $internalDkimPrivate;

        return $this;
    }

    public function getInternalDmark(): ?string
    {
        return $this->internalDmark;
    }

    public function setInternalDmark(?string $internalDmark): self
    {
        $this->internalDmark = $internalDmark;

        return $this;
    }

    public function getIsInternalSpfValid(): bool
    {
        return $this->isInternalSpfValid;
    }

    public function setIsInternalSpfValid(bool $isInternalSpfValid): self
    {
        $this->isInternalSpfValid = $isInternalSpfValid;

        return $this;
    }

    public function getIsInternalDkimValid(): bool
    {
        return $this->isInternalDkimValid;
    }

    public function setIsInternalDkimValid(bool $isInternalDkimValid): self
    {
        $this->isInternalDkimValid = $isInternalDkimValid;

        return $this;
    }

    public function getIsInternalDmarkValid(): bool
    {
        return $this->isInternalDmarkValid;
    }

    public function setIsInternalDmarkValid(bool $isInternalDmarkValid): self
    {
        $this->isInternalDmarkValid = $isInternalDmarkValid;

        return $this;
    }

    public function getIsInternalValid(): bool
    {
        if ($this->isInternalSpfValid && $this->isInternalDkimValid) {
            return true;
        }

        return false;
    }

//    public function setIsInternalValid(bool $isInternalValid): self
//    {
//        $this->isInternalValid = $isInternalValid;
//
//        return $this;
//    }

    public function getEmailMarketingApiKey(): ?string
    {
        return $this->emailMarketingApiKey;
    }

    public function setEmailMarketingApiKey(?string $emailMarketingApiKey): self
    {
        $this->emailMarketingApiKey = $emailMarketingApiKey;

        return $this;
    }

    public function getEmailMarketingSpf(): ?string
    {
        return $this->emailMarketingSpf;
    }

    public function setEmailMarketingSpf(?string $emailMarketingSpf): void
    {
        $this->emailMarketingSpf = $emailMarketingSpf;
    }

    public function getEmailMarketingDkim(): ?string
    {
        return $this->emailMarketingDkim;
    }

    public function setEmailMarketingDkim(?string $emailMarketingDkim): void
    {
        $this->emailMarketingDkim = $emailMarketingDkim;
    }

    public function getEmailMarketingDkimName(): ?string
    {
        return $this->emailMarketingDkimName;
    }

    public function setEmailMarketingDkimName(?string $emailMarketingDkimName): void
    {
        $this->emailMarketingDkimName = $emailMarketingDkimName;
    }

    public function getEmailMarketingDmark(): ?string
    {
        return $this->emailMarketingDmark;
    }

    public function setEmailMarketingDmark(?string $emailMarketingDmark): void
    {
        $this->emailMarketingDmark = $emailMarketingDmark;
    }

    public function getEmailMarketingSmtpUsername(): ?string
    {
        return $this->emailMarketingSmtpUsername;
    }

    public function setEmailMarketingSmtpUsername(?string $emailMarketingSmtpUsername): self
    {
        $this->emailMarketingSmtpUsername = $emailMarketingSmtpUsername;

        return $this;
    }

    public function getEmailMarketingSmtpPassword(): ?string
    {
        return $this->emailMarketingSmtpPassword;
    }

    public function setEmailMarketingSmtpPassword(?string $emailMarketingSmtpPassword): self
    {
        $this->emailMarketingSmtpPassword = $emailMarketingSmtpPassword;

        return $this;
    }

    public function getEmailMarketingSmtpPort(): ?string
    {
        return $this->emailMarketingSmtpPort;
    }

    public function setEmailMarketingSmtpPort(?string $emailMarketingSmtpPort): self
    {
        $this->emailMarketingSmtpPort = $emailMarketingSmtpPort;

        return $this;
    }

    public function getIsEmailMarketingSpfValid(): bool
    {
        return $this->isEmailMarketingSpfValid;
    }

    public function setIsEmailMarketingSpfValid(bool $isEmailMarketingSpfValid): self
    {
        $this->isEmailMarketingSpfValid = $isEmailMarketingSpfValid;

        return $this;
    }

    public function getIsEmailMarketingDkimValid(): bool
    {
        return $this->isEmailMarketingDkimValid;
    }

    public function setIsEmailMarketingDkimValid(bool $isEmailMarketingDkimValid): self
    {
        $this->isEmailMarketingDkimValid = $isEmailMarketingDkimValid;

        return $this;
    }

    public function getIsEmailMarketingDmarkValid(): bool
    {
        return $this->isEmailMarketingDmarkValid;
    }

    public function setIsEmailMarketingDmarkValid(bool $isEmailMarketingDmarkValid): self
    {
        $this->isEmailMarketingDmarkValid = $isEmailMarketingDmarkValid;

        return $this;
    }

    public function getIsEmailMarketingValid(): bool
    {
        return $this->isEmailMarketingValid;
    }

    public function setIsEmailMarketingValid(bool $isEmailMarketingValid): self
    {
        $this->isEmailMarketingValid = $isEmailMarketingValid;

        return $this;
    }

    public function getIsValid(): bool
    {
        if ($this->emailMarketingName === InternalEmailMarketing::SLUG) {
            return $this->getIsInternalValid();
        } else {
            return $this->getIsEmailMarketingValid();
        }
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getAvailableForInterface()
    {
        if ($this->getIsValid() && $this->getIsActive()) {
            return true;
        }

        return false;
    }

    public function getDateLastImportBounce(): ?DateTimeInterface
    {
        return $this->dateLastImportBounce;
    }

    public function setDateLastImportBounce(?DateTimeInterface $dateLastImportBounce): self
    {
        $this->dateLastImportBounce = $dateLastImportBounce;

        return $this;
    }

    public function getCreatedDist(): ?DateTimeInterface
    {
        return $this->createdDist;
    }

    public function setCreatedDist(?DateTimeInterface $createdDist): self
    {
        $this->createdDist = $createdDist;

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

    public function getUserGroup(): ?UserGroup
    {
        return $this->userGroup;
    }

    public function setUserGroup(?UserGroup $userGroup): self
    {
        $this->userGroup = $userGroup;

        return $this;
    }
}
