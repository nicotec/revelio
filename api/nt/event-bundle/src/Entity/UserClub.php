<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use DateInterval;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EventBundle\Repository\UserClubRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\String\ByteString;

#[ApiResource(
    shortName: 'nteventUserClub',
    normalizationContext: ['skip_null_values' => false, 'groups' => ['user_club:read']],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(DateFilter::class, properties: ['created' => 'desc'])]
#[ApiFilter(BooleanFilter::class, properties: ['isActive', 'isUnsubscribe'])]
#[ORM\Table(name: 'ntevent_user_club')]
#[ORM\Entity(repositoryClass: UserClubRepository::class)]
#[ORM\HasLifecycleCallbacks]
class UserClub implements UserInterface, PasswordAuthenticatedUserInterface
{
    const TO_STRING_FIELD = 'email';

    #[Groups(['user_club:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $memberNumber = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $email = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $civility = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $firstname = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $lastname = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $memories = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isNotJustificatory = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isCardToDo = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isVip = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isActive = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isValid = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isUnsubscribe = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateUnsubscribe = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTrash = false;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateInscription = null;

//    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $password = null;

//    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $passwordPlain = null;

//    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $passwordReminderCode = null;

//    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $passwordReminderExpire = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[Groups(['user_club:read'])]
    #[ORM\OneToMany(mappedBy: 'userClub', targetEntity: Inscription::class)]
    protected Collection $inscriptions;

    #[Groups(['user_club:read'])]
    #[ORM\OneToMany(mappedBy: 'userClub', targetEntity: Person::class)]
    protected Collection $persons;

    public function __construct()
    {
        $this->inscriptions = new ArrayCollection();
        $this->persons = new ArrayCollection();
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

    public function getMemberNumber(): ?string
    {
        return $this->memberNumber;
    }

    public function setMemberNumber(?string $memberNumber = null): self
    {
        $this->memberNumber = $memberNumber;

        return $this;
    }

    public function generateNumber(): void
    {
        $this->memberNumber = ByteString::fromRandom(10);
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = trim(strtolower($email));

        return $this;
    }

    public function getCivility(): ?string
    {
        return $this->civility;
    }

    public function setCivility(?string $civility): self
    {
        $this->civility = $civility;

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

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getMemories(): ?array
    {
        return $this->memories;
    }

    public function setMemories(?array $memories): self
    {
        $this->memories = $memories;

        return $this;
    }

    public function getIsNotJustificatory(): bool
    {
        return $this->isNotJustificatory;
    }

    public function setIsNotJustificatory(bool $isNotJustificatory): self
    {
        $this->isNotJustificatory = $isNotJustificatory;

        return $this;
    }

    public function getIsCardToDo(): bool
    {
        return $this->isCardToDo;
    }

    public function setIsCardToDo(bool $isCardToDo): self
    {
        $this->isCardToDo = $isCardToDo;

        return $this;
    }

    public function getIsVip(): bool
    {
        return $this->isVip;
    }

    public function setIsVip(bool $isVip): self
    {
        $this->isVip = $isVip;

        return $this;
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

    public function isValid(): bool
    {
        return $this->isValid;
    }

    public function setIsValid(bool $isValid): self
    {
        $this->isValid = $isValid;

        return $this;
    }

    public function getIsUnsubscribe(): bool
    {
        return $this->isUnsubscribe;
    }

    public function setIsUnsubscribe(bool $isUnsubscribe): self
    {
        $this->isUnsubscribe = $isUnsubscribe;

        return $this;
    }

    public function getDateUnsubscribe(): ?DateTimeInterface
    {
        return $this->dateUnsubscribe;
    }

    public function setDateUnsubscribe(?DateTimeInterface $dateUnsubscribe): self
    {
        $this->dateUnsubscribe = $dateUnsubscribe;

        return $this;
    }

    public function isTrash(): bool
    {
        return $this->isTrash;
    }

    public function setIsTrash(bool $isTrash): self
    {
        $this->isTrash = $isTrash;

        return $this;
    }

    public function getDateInscription(): ?DateTimeInterface
    {
        return $this->dateInscription;
    }

    public function setDateInscription(?DateTimeInterface $dateInscription): self
    {
        $this->dateInscription = $dateInscription;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getPasswordPlain(): ?string
    {
        if ($this->passwordPlain) {
            $this->passwordPlain = substr(base64_decode($this->passwordPlain), -4, -4);
        }

        return $this->passwordPlain;
    }

    public function setPasswordPlain(?string $passwordPlain): self
    {
        if ($passwordPlain) {
            $a = ByteString::fromRandom(4);
            $b = ByteString::fromRandom(4);
            $t = base64_encode($passwordPlain);

            $passwordPlain = $a . $t . $b;
        }

        $this->passwordPlain = $passwordPlain;

        return $this;
    }

    public function getPasswordReminderCode(): ?string
    {
        return $this->passwordReminderCode;
    }

    public function setPasswordReminderCode(?string $passwordReminderCode): self
    {
        $this->passwordReminderCode = $passwordReminderCode;

        return $this;
    }

    public function getPasswordReminderExpire(): ?DateTimeInterface
    {
        return $this->passwordReminderExpire;
    }

    public function setPasswordReminderExpire(?DateTimeInterface $passwordReminderExpire): self
    {
        $this->passwordReminderExpire = $passwordReminderExpire;

        return $this;
    }

    public function generatePasswordReminder(string $addIntervalSpec = 'PT2H', int $length = 12): string
    {
        $dt = new DateTime();
        $di = new DateInterval($addIntervalSpec);
        $dt->add($di);

        $this->setPasswordReminderCode(ByteString::fromRandom($length));
        $this->setPasswordReminderExpire($dt);

        return $this->passwordReminderCode;
    }

    public function isPasswordReminderValid($code = false): bool
    {
        if ($this->passwordReminderExpire instanceof DateTime
            && $this->passwordReminderExpire->format('YmdHi') > date('YmdHi')
            && $code === $this->passwordReminderCode
        ) {
            return true;
        }

        return false;
    }

    public function getCreated(): DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(DateTimeInterface $created): self
    {
        $this->created = $created;

        return $this;
    }

    public function getUpdated(): DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(DateTimeInterface $updated): self
    {
        $this->updated = $updated;

        return $this;
    }

    /**
     * @return Collection|Inscription[]
     */
    public function getInscriptions(): Collection|array
    {
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): self
    {
        if (!$this->inscriptions->contains($inscription)) {
            $this->inscriptions[] = $inscription;
            $inscription->setUserClub($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): self
    {
        if ($this->inscriptions->removeElement($inscription)) {
            // set the owning side to null (unless already changed)
            if ($inscription->getUserClub() === $this) {
                $inscription->setUserClub(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Person[]
     */
    public function getPersons(): Collection|array
    {
        return $this->persons;
    }

    public function addPerson(Person $person): self
    {
        if (!$this->persons->contains($person)) {
            $this->persons[] = $person;
            $person->setUserClub($this);
        }

        return $this;
    }

    public function removePerson(Person $person): self
    {
        if ($this->persons->removeElement($person)) {
            // set the owning side to null (unless already changed)
            if ($person->getUserClub() === $this) {
                $person->setUserClub(null);
            }
        }

        return $this;
    }

    public function getRoles(): array
    {
        $roles[] = 'ROLE_CLUB';

        return array_unique($roles);
    }

    /**
     * @deprecated Symfony 5.3
     */
    public function getSalt()
    {
        // TODO: Implement getSalt() method.
    }

    /**
     * @deprecated Symfony 5.3
     */
    public function eraseCredentials()
    {
        // TODO: Implement eraseCredentials() method.
    }

    /**
     * @deprecated Symfony 5.3
     */
    public function getUsername(): string
    {
        return (string)$this->email;
    }

    public function getUserIdentifier(): string
    {
        return (string)$this->email;
    }
}
