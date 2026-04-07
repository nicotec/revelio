<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter as Filter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EventBundle\Repository\EventRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(
    shortName: 'nteventEvent',
//    normalizationContext: ['skip_null_values' => false, 'groups' => ['event:read']],
//    order: ['idOld' => 'DESC'],
)]
#[ApiFilter(PropertyFilter::class)]
#[ApiFilter(Filter\OrderFilter::class, properties: ['dateEventStart' => 'desc', 'dateEventEnd', 'isArchive' => false, 'created' => 'desc'])]
#[ApiFilter(Filter\BooleanFilter::class, properties: ['isOnline', 'isArchive', 'isTrash'])]
#[ApiFilter(Filter\DateFilter::class, properties: ['dateEventStart', 'dateEventEnd'])]
#[ORM\Table(name: 'ntevent_event')]
#[ORM\Entity(repositoryClass: EventRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Event
{
//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $titleForYou = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $image = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isArchive = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateEventStart = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateEventEnd = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isEventAllDay = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isOnline = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDateOnline = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateOnlineStart = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateOnlineEnd = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isOnlineAllDay = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isInscriptionActive = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $inscriptionType = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isAutomaticValidatedInscription = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateInscriptionStart = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateInscriptionEnd = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isInscriptionAllDay = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbInscriptionMax = 0;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbPreInscriptionMax = 0;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isInscriptionOverbooking = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isUserConfirmation = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $linkInscriptionExternal = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailContact = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $phone = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isAddressActive = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressStreet = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressAdditional = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $city = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $zipcode = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $country = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $timezone = null;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTrash = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isLock = false;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\ManyToOne(targetEntity: EventGroup::class, inversedBy: 'events')]
    protected ?EventGroup $eventGroup = null;

    #[ORM\OneToMany(mappedBy: 'event', targetEntity: Inscription::class, orphanRemoval: true)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    protected Collection $inscriptions;

//    #[Groups(['event:read', 'user_club:read'])]
    #[ORM\OneToMany(mappedBy: 'event', targetEntity: EventLang::class, orphanRemoval: true)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    protected Collection $eventLangs;

//    #[Groups(['event:read'])]
    #[ORM\OneToMany(mappedBy: 'event', targetEntity: EventLangDoc::class)]
    protected Collection $eventLangDocs;

//    #[Groups(['event:read'])]
    #[ORM\ManyToOne(targetEntity: EventCat::class, inversedBy: 'events')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?EventCat $eventCat = null;

    public function __construct()
    {
        $this->inscriptions = new ArrayCollection();
        $this->eventLangs = new ArrayCollection();
        $this->eventLangDocs = new ArrayCollection();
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

    public function getTitleForYou(): ?string
    {
        return $this->titleForYou;
    }

    public function setTitleForYou(?string $titleForYou): Event
    {
        $this->titleForYou = $titleForYou;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function getIsArchive(): bool
    {
        return $this->isArchive;
    }

    public function setIsArchive(bool $isArchive): self
    {
        $this->isArchive = $isArchive;

        return $this;
    }

    public function getDateEventStart(): ?DateTimeInterface
    {
        return $this->dateEventStart;
    }

    public function setDateEventStart(?DateTimeInterface $dateEventStart): self
    {
        $this->dateEventStart = $dateEventStart;

        return $this;
    }

    public function getDateEventEnd(): ?DateTimeInterface
    {
        return $this->dateEventEnd;
    }

    public function setDateEventEnd(?DateTimeInterface $dateEventEnd): self
    {
        $this->dateEventEnd = $dateEventEnd;

        return $this;
    }

    public function getIsEventAllDay(): bool
    {
        return $this->isEventAllDay;
    }

    public function setIsEventAllDay(bool $isEventAllDay): self
    {
        $this->isEventAllDay = $isEventAllDay;

        return $this;
    }

    public function getIsOnline(): bool
    {
        return $this->isOnline;
    }

    public function setIsOnline(bool $isOnline): self
    {
        $this->isOnline = $isOnline;

        return $this;
    }

    public function getIsDateOnline(): bool
    {
        return $this->isDateOnline;
    }

    public function setIsDateOnline(bool $isDateOnline): self
    {
        $this->isDateOnline = $isDateOnline;

        return $this;
    }

    public function getDateOnlineStart(): ?DateTimeInterface
    {
        return $this->dateOnlineStart;
    }

    public function setDateOnlineStart(?DateTimeInterface $dateOnlineStart): self
    {
        $this->dateOnlineStart = $dateOnlineStart;

        return $this;
    }

    public function getDateOnlineEnd(): ?DateTimeInterface
    {
        return $this->dateOnlineEnd;
    }

    public function setDateOnlineEnd(?DateTimeInterface $dateOnlineEnd): self
    {
        $this->dateOnlineEnd = $dateOnlineEnd;

        return $this;
    }

    public function getIsOnlineAllDay(): bool
    {
        return $this->isOnlineAllDay;
    }

    public function setIsOnlineAllDay(bool $isOnlineAllDay): self
    {
        $this->isOnlineAllDay = $isOnlineAllDay;

        return $this;
    }

    public function getIsInscriptionActive(): bool
    {
        return $this->isInscriptionActive;
    }

    public function setIsInscriptionActive(bool $isInscriptionActive): self
    {
        $this->isInscriptionActive = $isInscriptionActive;

        return $this;
    }

    public function getInscriptionType(): ?int
    {
        return $this->inscriptionType;
    }

    public function setInscriptionType(?int $inscriptionType): self
    {
        $this->inscriptionType = $inscriptionType;

        return $this;
    }

    public function getIsAutomaticValidatedInscription(): bool
    {
        return $this->isAutomaticValidatedInscription;
    }

    public function setIsAutomaticValidatedInscription(bool $isAutomaticValidatedInscription): self
    {
        $this->isAutomaticValidatedInscription = $isAutomaticValidatedInscription;

        return $this;
    }

    public function getDateInscriptionStart(): ?DateTimeInterface
    {
        return $this->dateInscriptionStart;
    }

    public function setDateInscriptionStart(?DateTimeInterface $dateInscriptionStart): self
    {
        $this->dateInscriptionStart = $dateInscriptionStart;

        return $this;
    }

    public function getDateInscriptionEnd(): ?DateTimeInterface
    {
        return $this->dateInscriptionEnd;
    }

    public function setDateInscriptionEnd(?DateTimeInterface $dateInscriptionEnd): self
    {
        $this->dateInscriptionEnd = $dateInscriptionEnd;

        return $this;
    }

    public function getIsInscriptionAllDay(): bool
    {
        return $this->isInscriptionAllDay;
    }

    public function setIsInscriptionAllDay(bool $isInscriptionAllDay): self
    {
        $this->isInscriptionAllDay = $isInscriptionAllDay;

        return $this;
    }

    public function getNbInscriptionMax(): int
    {
        return $this->nbInscriptionMax;
    }

    public function setNbInscriptionMax(int $nbInscriptionMax): self
    {
        $this->nbInscriptionMax = $nbInscriptionMax;

        return $this;
    }

    public function getNbPreInscriptionMax(): int
    {
        return $this->nbPreInscriptionMax;
    }

    public function setNbPreInscriptionMax(int $nbPreInscriptionMax): self
    {
        $this->nbPreInscriptionMax = $nbPreInscriptionMax;

        return $this;
    }

    public function getIsInscriptionOverbooking(): bool
    {
        return $this->isInscriptionOverbooking;
    }

    public function setIsInscriptionOverbooking(bool $isInscriptionOverbooking): self
    {
        $this->isInscriptionOverbooking = $isInscriptionOverbooking;

        return $this;
    }

    public function getIsUserConfirmation(): bool
    {
        return $this->isUserConfirmation;
    }

    public function setIsUserConfirmation(bool $isUserConfirmation): self
    {
        $this->isUserConfirmation = $isUserConfirmation;

        return $this;
    }

    public function getLinkInscriptionExternal(): ?string
    {
        return $this->linkInscriptionExternal;
    }

    public function setLinkInscriptionExternal(?string $linkInscriptionExternal): self
    {
        $this->linkInscriptionExternal = $linkInscriptionExternal;

        return $this;
    }

    public function getEmailContact(): ?string
    {
        return $this->emailContact;
    }

    public function setEmailContact(?string $emailContact): self
    {
        $this->emailContact = $emailContact;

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

    public function getIsAddressActive(): bool
    {
        return $this->isAddressActive;
    }

    public function setIsAddressActive(bool $isAddressActive): self
    {
        $this->isAddressActive = $isAddressActive;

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

    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    public function setTimezone(?string $timezone): self
    {
        $this->timezone = $timezone;

        return $this;
    }

    public function isTrash(): bool
    {
        return $this->isTrash;
    }

    public function setIsTrash(bool $isTrash): Event
    {
        $this->isTrash = $isTrash;

        return $this;
    }

    public function isLock(): bool
    {
        return $this->isLock;
    }

    public function setIsLock(bool $isLock): self
    {
        $this->isLock = $isLock;

        return $this;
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

    public function getEventGroup(): ?EventGroup
    {
        return $this->eventGroup;
    }

    public function setEventGroup(?EventGroup $eventGroup): self
    {
        $this->eventGroup = $eventGroup;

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
            $inscription->setEvent($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): self
    {
        if ($this->inscriptions->contains($inscription)) {
            $this->inscriptions->removeElement($inscription);
            // set the owning side to null (unless already changed)
            if ($inscription->getEvent() === $this) {
                $inscription->setEvent(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|EventLang[]
     */
    public function getEventLangs(): Collection|array
    {
        return $this->eventLangs;
    }

    public function addEventLang(EventLang $eventLang): self
    {
        if (!$this->eventLangs->contains($eventLang)) {
            $this->eventLangs[] = $eventLang;
            $eventLang->setEvent($this);
        }

        return $this;
    }

    public function removeEventLang(EventLang $eventLang): self
    {
        if ($this->eventLangs->contains($eventLang)) {
            $this->eventLangs->removeElement($eventLang);
            // set the owning side to null (unless already changed)
            if ($eventLang->getEvent() === $this) {
                $eventLang->setEvent(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|EventLangDoc[]
     */
    public function getEventLangDocs(): Collection|array
    {
        return $this->eventLangDocs;
    }

    public function addEventLangDoc(EventLangDoc $eventLangDoc): self
    {
        if (!$this->eventLangDocs->contains($eventLangDoc)) {
            $this->eventLangDocs[] = $eventLangDoc;
            $eventLangDoc->setEvent($this);
        }

        return $this;
    }

    public function removeEventLangDoc(EventLangDoc $eventLangDoc): self
    {
        if ($this->eventLangDocs->contains($eventLangDoc)) {
            $this->eventLangDocs->removeElement($eventLangDoc);
            // set the owning side to null (unless already changed)
            if ($eventLangDoc->getEvent() === $this) {
                $eventLangDoc->setEvent(null);
            }
        }

        return $this;
    }

    public function getEventCat(): ?EventCat
    {
        return $this->eventCat;
    }

    public function setEventCat(?EventCat $eventCat): self
    {
        $this->eventCat = $eventCat;

        return $this;
    }
}
