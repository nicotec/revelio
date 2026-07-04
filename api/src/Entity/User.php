<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Util\User\SettingsDefault;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Util\User\UserCrmInterface;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    normalizationContext: ['groups' => ['user:read']],
)]
#[ORM\Table(name: 'app_user')]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\HasLifecycleCallbacks]
class User implements UserInterface, PasswordAuthenticatedUserInterface, UserCrmInterface
{
    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::STRING, unique: true)]
    protected string $email;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $password = null;

    protected ?string $plainPassword = null;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $roles = null;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::BOOLEAN, nullable: false)]
    protected bool $isEnabled = false;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDeleted = false;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isExpired = false;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $slugForgetPassword = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?DateTimeInterface $dateForgetPassword;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDoubleAuthentication = false;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $methodDoubleAuthentication = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $slugDoubleAuthentication = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?DateTimeInterface $dateDoubleAuthentication;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    private int $nbTrailsDoubleAuthentication = 0;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $firstname = null;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $lastname = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    private ?string $language = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $phone = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $photoUrl = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $settings = null;

    #[Groups(['user:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isNotifyByEmail = false;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?DateTimeInterface $created;

    #[Groups(['user:read', 'voterUser:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?DateTimeInterface $updated;

    #[ORM\PrePersist]
    public function prePersist()
    {
        $now = new DateTime();

        $this->created = $now;
        $this->updated = $now;
    }

    #[ORM\PreUpdate]
    public function preUpdate()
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }

    /**
     * @return string
     * @deprecated Symfony 6.0
     */
    public function getUsername(): string
    {
        return $this->email;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_ADMIN';

        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    public function getIsEnabled(): bool
    {
        return $this->isEnabled;
    }

    public function setIsEnabled(bool $isEnabled): User
    {
        $this->isEnabled = $isEnabled;

        return $this;
    }

    public function eraseCredentials(): void
    {
        $this->plainPassword = null;
    }

    public function getIsDeleted(): bool
    {
        return $this->isDeleted;
    }

    public function setIsDeleted(bool $isDeleted): self
    {
        $this->isDeleted = $isDeleted;

        return $this;
    }

    public function getIsExpired(): bool
    {
        return $this->isExpired;
    }

    public function setIsExpired(bool $isExpired): self
    {
        $this->isExpired = $isExpired;

        return $this;
    }

    public function getSlugForgetPassword(): ?string
    {
        return $this->slugForgetPassword;
    }

    public function setSlugForgetPassword(?string $slugForgetPassword): void
    {
        $this->slugForgetPassword = $slugForgetPassword;
    }

    public function getDateForgetPassword(): ?DateTimeInterface
    {
        return $this->dateForgetPassword;
    }

    public function setDateForgetPassword(?DateTimeInterface $dateForgetPasswordValid): void
    {
        $this->dateForgetPassword = $dateForgetPasswordValid;
    }

    public function isDoubleAuthentication(): bool
    {
        return $this->isDoubleAuthentication;
    }

    public function setIsDoubleAuthentication(bool $isDoubleAuthentication): self
    {
        $this->isDoubleAuthentication = $isDoubleAuthentication;

        return $this;
    }

    public function getMethodDoubleAuthentication(): ?string
    {
        return $this->methodDoubleAuthentication;
    }

    public function setMethodDoubleAuthentication(?string $methodDoubleAuthentication): self
    {
        $this->methodDoubleAuthentication = $methodDoubleAuthentication;

        return $this;
    }

    public function getSlugDoubleAuthentication(): ?string
    {
        return $this->slugDoubleAuthentication;
    }

    public function setSlugDoubleAuthentication(?string $slugDoubleAuthentication): self
    {
        $this->slugDoubleAuthentication = $slugDoubleAuthentication;

        return $this;
    }

    public function getDateDoubleAuthentication(): ?DateTimeInterface
    {
        return $this->dateDoubleAuthentication;
    }

    public function setDateDoubleAuthentication(?DateTimeInterface $dateDoubleAuthentication): self
    {
        $this->dateDoubleAuthentication = $dateDoubleAuthentication;

        return $this;
    }

    public function getNbTrailsDoubleAuthentication(): int
    {
        return $this->nbTrailsDoubleAuthentication;
    }

    public function setNbTrailsDoubleAuthentication(int $nbTrailsDoubleAuthentication): self
    {
        $this->nbTrailsDoubleAuthentication = $nbTrailsDoubleAuthentication;

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): self
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): self
    {
        $this->lastname = $lastname;

        return $this;
    }

    #[Groups(['user:read'])]
    public function getName(): ?string
    {
        return trim($this->lastname . ' ' . $this->firstname);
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

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getPhotoUrl(): ?string
    {
        return $this->photoUrl;
    }

    public function setPhotoUrl(?string $photoUrl): self
    {
        $this->photoUrl = $photoUrl;

        return $this;
    }

    public function getSettings(): ?array
    {
        return SettingsDefault::getSettings($this->settings);
    }

    public function setSettings(?array $settings): self
    {
        $this->settings = SettingsDefault::setSettings($this->settings, $settings);

        return $this;
    }

    public function getIsNotifyByEmail(): bool
    {
        return $this->isNotifyByEmail;
    }

    public function setIsNotifyByEmail(bool $isNotifyByEmail): self
    {
        $this->isNotifyByEmail = $isNotifyByEmail;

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
}
