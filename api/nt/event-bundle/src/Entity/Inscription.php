<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EventBundle\Repository\InscriptionRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'nteventInscription')]
#[ORM\Table(name: 'ntevent_inscription')]
#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
class Inscription
{
    const STATUS_INSCRIPTION_NULL = 0;
    const STATUS_INSCRIPTION_VALID = 1;
    const STATUS_INSCRIPTION_WAITING = 2;
    const STATUS_INSCRIPTION_REFUSE = 3;

    const STATUS_CONFIRMATION_NULL = 0;
    const STATUS_CONFIRMATION_OK = 1;
    const STATUS_CONFIRMATION_NOT = 2;

    const STATUS_AFTER_NULL = 0;
    const STATUS_AFTER_PARTICIPATE = 1;
    const STATUS_AFTER_ABSENT = 2;

    #[Groups(['user_club:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateInscription = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateDecisionAdmin = null;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $isVip = 0;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $statusInscription = self::STATUS_INSCRIPTION_NULL;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $statusConfirmation = self::STATUS_CONFIRMATION_NULL;

    #[Groups(['user_club:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $statusAfter = self::STATUS_AFTER_NULL;

//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isValid = 0;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isToCancel = 0;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isRefuse = 0;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isPresent;

    #[Groups(['user_club:read'])]
    #[ORM\ManyToOne(targetEntity: Event::class, inversedBy: 'inscriptions')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Event $event;

    #[ORM\ManyToOne(targetEntity: UserClub::class, inversedBy: 'inscriptions')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserClub $userClub = null;

    #[Groups(['user_club:read'])]
    #[ORM\OneToMany(mappedBy: 'inscription', targetEntity: Person::class, orphanRemoval: true)]
    protected Collection $persons;

    public function __construct()
    {
        $this->persons = new ArrayCollection();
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

    public function getDateDecisionAdmin(): ?DateTimeInterface
    {
        return $this->dateDecisionAdmin;
    }

    public function setDateDecisionAdmin(?DateTimeInterface $dateDecisionAdmin): self
    {
        $this->dateDecisionAdmin = $dateDecisionAdmin;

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

    public function getIsVip(): bool
    {
        return $this->isVip;
    }

    public function setIsVip(bool $isVip): self
    {
        $this->isVip = $isVip;

        return $this;
    }

    public function getStatusInscription(): int
    {
        return $this->statusInscription;
    }

    public function setStatusInscription(int $statusInscription): self
    {
        $this->statusInscription = $statusInscription;

        return $this;
    }

    public function getStatusConfirmation(): int
    {
        return $this->statusConfirmation;
    }

    public function setStatusConfirmation(int $statusConfirmation): self
    {
        $this->statusConfirmation = $statusConfirmation;

        return $this;
    }

    public function getStatusAfter(): int
    {
        return $this->statusAfter;
    }

    public function setStatusAfter(int $statusAfter): self
    {
        $this->statusAfter = $statusAfter;

        return $this;
    }

//    public function getIsValid(): ?bool
//    {
//        return $this->isValid;
//    }
//
//    public function setIsValid(?bool $isValid): self
//    {
//        $this->isValid = $isValid;
//
//        return $this;
//    }
//
//    public function getIsToCancel(): ?bool
//    {
//        return $this->isToCancel;
//    }
//
//    public function setIsToCancel(?bool $isToCancel): self
//    {
//        $this->isToCancel = $isToCancel;
//
//        return $this;
//    }
//
//    public function getIsRefuse(): ?bool
//    {
//        return $this->isRefuse;
//    }
//
//    public function setIsRefuse(?bool $isRefuse): self
//    {
//        $this->isRefuse = $isRefuse;
//
//        return $this;
//    }
//
//    public function getIsPresent(): ?bool
//    {
//        return $this->isPresent;
//    }
//
//    public function setIsPresent(?bool $isPresent): self
//    {
//        $this->isPresent = $isPresent;
//
//        return $this;
//    }

    public function getEvent(): Event
    {
        return $this->event;
    }

    public function setEvent(Event $event): self
    {
        $this->event = $event;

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
            $person->setInscription($this);
        }

        return $this;
    }

    public function removePerson(Person $person): self
    {
        if ($this->persons->contains($person)) {
            $this->persons->removeElement($person);
            // set the owning side to null (unless already changed)
            if ($person->getInscription() === $this) {
                $person->setInscription(null);
            }
        }

        return $this;
    }

    /**
     * ----------------------------CALCUL--------------------------------
     * @todo à déplacer
     * @deprecated
     */
    public function getStatusFinal()
    {
        if ($this->statusAfter
            && (new DateTime()) > $this->getEvent()->getDateEventEnd()) {
            return $this->statusAfter;
        }

        if ($this->statusConfirmation) {
            return $this->statusConfirmation;
        }

        if ($this->statusInscription) {
            return $this->statusInscription;
        }

        return '?????';
    }
}
