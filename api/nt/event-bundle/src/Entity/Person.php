<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Nicotec\EventBundle\Repository\PersonRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'nteventPerson')]
#[ORM\Table(name: 'ntevent_person')]
#[ORM\Entity(repositoryClass: PersonRepository::class)]
class Person
{
    #[Groups(['user_club:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isPrincipal = false;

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
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $phone = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressStreet = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressAdditional = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $city = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $zipcode = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $country = null;

    #[ORM\ManyToOne(targetEntity: Inscription::class, inversedBy: 'persons')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Inscription $inscription;

    #[ORM\ManyToOne(targetEntity: UserClub::class, inversedBy: 'persons')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserClub $userClub = null;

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

    public function getIsPrincipal(): bool
    {
        return $this->isPrincipal;
    }

    public function setIsPrincipal(bool $isPrincipal): self
    {
        $this->isPrincipal = $isPrincipal;

        return $this;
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

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    public function getAddressStreet(): ?string
    {
        return $this->addressStreet;
    }

    public function setAddressStreet(?string $addressStreet): self
    {
        $this->addressStreet = $addressStreet;

        return $this;
    }

    public function getAddressAdditional(): ?string
    {
        return $this->addressAdditional;
    }

    public function setAddressAdditional(?string $addressAdditional): self
    {
        $this->addressAdditional = $addressAdditional;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getZipcode(): ?string
    {
        return $this->zipcode;
    }

    public function setZipcode(?string $zipcode): self
    {
        $this->zipcode = $zipcode;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $this->country = $country;

        return $this;
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function setInscription(Inscription $inscription): self
    {
        $this->inscription = $inscription;

        return $this;
    }

    public function getUserClub(): ?UserClub
    {
        return $this->userClub;
    }

    public function setUserClub(?UserClub $userClub): self
    {
        $this->userClub = $userClub;

        return $this;
    }
}
