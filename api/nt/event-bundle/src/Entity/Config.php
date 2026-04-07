<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Nicotec\EventBundle\Repository\ConfigRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'nteventConfig')]
#[ORM\Table(name: 'ntevent_config')]
#[ORM\Entity(repositoryClass: ConfigRepository::class)]
class Config
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $code = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isJustificatoryRegistration = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isAutoValidUserEventRegisterDefault = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isMemberCardToDoRegistration = false;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbActionMin = 0;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressFrom = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressFromName = null;

    /** Si vide c'est "address_from" qui fera le reply */
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressReplyTo = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressAdmin = null;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $priority = 0;

    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $languageDefault = 'en';

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $languagesAvailable = ['en'];

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $domain = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $domainDev = null;

    /**
     * @example https://www.site.com/pw/{key} (url)
     * @example club.passNew (Route name)
     */
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $pathChangePassword = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $prefixTitleCopy = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isAlertUserRegistration = true;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isAlertEventRegistrationFull = true;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isRecaptcha = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $recaptchaKeyPublic = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $recaptchaKeySecret = null;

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

    public function getIsJustificatoryRegistration(): bool
    {
        return $this->isJustificatoryRegistration;
    }

    public function setIsJustificatoryRegistration(bool $isJustificatoryRegistration): self
    {
        $this->isJustificatoryRegistration = $isJustificatoryRegistration;

        return $this;
    }

    public function getIsAutoValidUserEventRegisterDefault(): bool
    {
        return $this->isAutoValidUserEventRegisterDefault;
    }

    public function setIsAutoValidUserEventRegisterDefault(bool $isAutoValidUserEventRegisterDefault): self
    {
        $this->isAutoValidUserEventRegisterDefault = $isAutoValidUserEventRegisterDefault;

        return $this;
    }

    public function getIsMemberCardToDoRegistration(): bool
    {
        return $this->isMemberCardToDoRegistration;
    }

    public function setIsMemberCardToDoRegistration(bool $isMemberCardToDoRegistration): self
    {
        $this->isMemberCardToDoRegistration = $isMemberCardToDoRegistration;

        return $this;
    }

    /**
     * @deprecated créer un evenement de validation pour le bundle sharholder
     */
    public function getNbActionMin(): int
    {
        return $this->nbActionMin;
    }

    /**
     * @deprecated créer un evenement de validation pour le bundle sharholder
     */
    public function setNbActionMin(int $nbActionMin): self
    {
        $this->nbActionMin = $nbActionMin;

        return $this;
    }

    public function getAddressFrom(): ?string
    {
        return $this->addressFrom;
    }

    public function setAddressFrom(?string $addressFrom): self
    {
        $this->addressFrom = $addressFrom;

        return $this;
    }

    public function getAddressFromName(): ?string
    {
        return $this->addressFromName;
    }

    public function setAddressFromName(?string $addressFromName): self
    {
        $this->addressFromName = $addressFromName;

        return $this;
    }

    public function getAddressReplyTo(): ?string
    {
        return $this->addressReplyTo;
    }

    public function setAddressReplyTo(?string $addressReplyTo): self
    {
        $this->addressReplyTo = $addressReplyTo;

        return $this;
    }

    public function getAddressAdmin(): ?string
    {
        return $this->addressAdmin;
    }

    public function setAddressAdmin(?string $addressAdmin): self
    {
        $this->addressAdmin = $addressAdmin;

        return $this;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function setPriority(int $priority): self
    {
        $this->priority = $priority;

        return $this;
    }

    public function getLanguageDefault(): ?string
    {
        return $this->languageDefault;
    }

    public function setLanguageDefault(?string $languageDefault): self
    {
        $this->languageDefault = $languageDefault;

        return $this;
    }

    public function getLanguagesAvailable(): ?array
    {
        return $this->languagesAvailable;
    }

    public function setLanguagesAvailable(?array $languagesAvailable): self
    {
        $this->languagesAvailable = $languagesAvailable;

        return $this;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }

    public function setDomain(?string $domain): self
    {
        $this->domain = $domain;

        return $this;
    }

    public function getDomainDev(): ?string
    {
        return $this->domainDev;
    }

    public function setDomainDev(?string $domainDev): self
    {
        $this->domainDev = $domainDev;

        return $this;
    }

    public function getPathChangePassword(): ?string
    {
        return $this->pathChangePassword;
    }

    public function setPathChangePassword(?string $pathChangePassword): self
    {
        $this->pathChangePassword = $pathChangePassword;

        return $this;
    }

    public function getPrefixTitleCopy(): ?string
    {
        return $this->prefixTitleCopy;
    }

    public function setPrefixTitleCopy(?string $prefixTitleCopy): self
    {
        $this->prefixTitleCopy = $prefixTitleCopy;

        return $this;
    }

    public function getIsAlertUserRegistration(): bool
    {
        return $this->isAlertUserRegistration;
    }

    public function setIsAlertUserRegistration(bool $isAlertUserRegistration): self
    {
        $this->isAlertUserRegistration = $isAlertUserRegistration;

        return $this;
    }

    public function getIsAlertEventRegistrationFull(): bool
    {
        return $this->isAlertEventRegistrationFull;
    }

    public function setIsAlertEventRegistrationFull(bool $isAlertEventRegistrationFull): self
    {
        $this->isAlertEventRegistrationFull = $isAlertEventRegistrationFull;

        return $this;
    }

    public function getIsRecaptcha(): bool
    {
        return $this->isRecaptcha;
    }

    public function setIsRecaptcha(bool $isRecaptcha): self
    {
        $this->isRecaptcha = $isRecaptcha;

        return $this;
    }

    public function getRecaptchaKeyPublic(): ?string
    {
        return $this->recaptchaKeyPublic;
    }

    public function setRecaptchaKeyPublic(?string $recaptchaKeyPublic): self
    {
        $this->recaptchaKeyPublic = $recaptchaKeyPublic;

        return $this;
    }

    public function getRecaptchaKeySecret(): ?string
    {
        return $this->recaptchaKeySecret;
    }

    public function setRecaptchaKeySecret(?string $recaptchaKeySecret): self
    {
        $this->recaptchaKeySecret = $recaptchaKeySecret;

        return $this;
    }
}
