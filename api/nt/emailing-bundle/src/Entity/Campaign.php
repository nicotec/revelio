<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Nicotec\EmailingBundle\Util\RandomizerEngine;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Mime\Email;
use Symfony\Component\Serializer\Annotation\Groups;

//use Nicotec\EmailingBundle\State\CampaignProcessor;

#[ApiResource(
    shortName: 'ntemCampaign',
    paginationItemsPerPage: 25,
    paginationMaximumItemsPerPage: 100,
)]
#[Get(
    normalizationContext: ['groups' => ['campaign:read']],
    security: "is_granted('CAMPAIGN_READ', object)"
)]
#[GetCollection(
    normalizationContext: ['groups' => ['campaign:read', 'campaign:collection:get']],
    security: "is_granted('CAMPAIGN_READ', object)"
)]
#[Put(security: "is_granted('CAMPAIGN_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('CAMPAIGN_CREATE', object)")]
#[Delete(security: "is_granted('CAMPAIGN_DELETE', object)")]
//#[ApiFilter(Filter\DateFilter::class, properties: ['dateSubmit' => Filter\DateFilter::INCLUDE_NULL_BEFORE ])]
//#[ApiFilter(Filter\SearchFilter::class, properties: ['created' => 'asc'])]
#[ApiFilter(PropertyFilter::class)]
#[ApiFilter(Filter\BooleanFilter::class, properties: ['isTest' => false, 'isTrash' => true])]
#[ApiFilter(Filter\OrderFilter::class, properties: ['dateSubmit' => 'desc'])]
#[ORM\Table(name: 'ntem_campaign')]
#[ORM\Entity(repositoryClass: CampaignRepository::class)]
#[ORM\HasLifecycleCallbacks]
//#[ORM\EntityListeners(['Nicotec\EmailingBundle\EventListener\CampaignOrmEvent'])]
class Campaign
{
    const TO_STRING_FIELD = 'id';

    #[Groups(['campaign:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected ?LazyUuidFromString $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING, unique: true, nullable: true)]
    protected ?string $slug = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $fromAddress;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $fromFirstname = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $fromLastname = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $userIdentities = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $bddIdentities = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $infos = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $countAddress = 0;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $replyTo = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $priority = Email::PRIORITY_NORMAL;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isValidForSent = false;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::INTEGER)]
    protected int $state = 10;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $errors = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTest = false;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTrash = false;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateSubmit = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[Groups(['campaign:read'])]
    #[ORM\OneToMany(mappedBy: 'campaign', targetEntity: 'CampaignLang', orphanRemoval: true)]
    protected Collection $campaignLangs;

    #[Groups(['campaign:read'])]
    #[ORM\ManyToOne(targetEntity: 'CampaignCategory', inversedBy: 'campaigns')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?CampaignCategory $campaignCategory = null;

    #[Groups(['campaign:read'])]
    #[ORM\ManyToOne(targetEntity: 'MailFrom')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?MailFrom $mailFrom = null;

    #[Groups(['campaign:read'])]
    #[ORM\OneToMany(mappedBy: 'campaign', targetEntity: 'Statistic', orphanRemoval: true)]
    protected Collection $statistics;

    /** @todo : utiliser $statistics à l'avenir */
//    #[Groups(['campaign:read'])]
//    protected ?array $statisticsArray = [];

    #[ORM\OneToMany(mappedBy: 'campaign', targetEntity: 'Recipient', orphanRemoval: true)]
    protected Collection $recipients;

    #[Groups(['campaign:read'])]
    #[ORM\ManyToOne(targetEntity: 'User')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?User $user = null;

    #[Groups(['campaign:read'])]
    #[ORM\ManyToOne(targetEntity: 'Domain')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    /** @deprecated */
    protected ?Domain $domain = null;

    #[Groups(['campaign:read'])]
    #[ORM\ManyToOne(targetEntity: 'ModelNewsletter', inversedBy: 'campaigns')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?ModelNewsletter $modelNewsletter = null;

    public function __construct()
    {
        $this->campaignLangs = new ArrayCollection();
        $this->statistics = new ArrayCollection();
        $this->recipients = new ArrayCollection();
    }

    public function __clone()
    {
        $this->id = null;
        $this->idOld = null;
        $this->state = 10;
        $this->countAddress = 0;
        $this->dateSubmit = null;

        $this->prePersist();
    }

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $now = new DateTime();

        $this->created = $now;
        $this->updated = $now;

        $this->slug = RandomizerEngine::getSlug();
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

    public function setIdOld(?int $idOld): self
    {
        $this->idOld = $idOld;

        return $this;
    }

    #[Groups(['campaign:read'])]
    public function getTitles(): array
    {
        $titles = [];

        foreach ($this->getCampaignLangs() as $campaignLang) {
            $titles[] = $campaignLang->getSubject();
        }

        return $titles;
    }

    /**
     * @return Collection|CampaignLang[]
     */
    public function getCampaignLangs(): Collection|array
    {
        return $this->campaignLangs;
    }

    #[Groups(['campaign:read'])]
    public function getLanguages(): array
    {
        $titles = [];

        foreach ($this->getCampaignLangs() as $campaignLang) {
            $titles[] = $campaignLang->getLanguage();
        }

        return $titles;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getFromAddress(): ?string
    {
        return $this->fromAddress;
    }

//    #[Groups(['campaign:read'])]

    public function setFromAddress(?string $fromAddress): self
    {
        $this->fromAddress = $fromAddress;

        return $this;
    }

//    #[Groups(['campaign:read'])]

    public function getEmailPrefix(): string
    {
        if ($this->fromAddress) {
            return strstr($this->fromAddress, '@', true);
        }

        return '';
    }

    public function getEmailDomain(): string
    {
        if ($this->fromAddress) {
            return substr(strstr($this->fromAddress, '@'), 1);
        }

        return '';
    }

    public function getFromFirstname(): ?string
    {
        return $this->fromFirstname;
    }

    public function setFromFirstname(?string $fromFirstname): self
    {
        $this->fromFirstname = $fromFirstname;

        return $this;
    }

    public function getFromLastname(): ?string
    {
        return $this->fromLastname;
    }

    public function setFromLastname(?string $fromLastname): self
    {
        $this->fromLastname = $fromLastname;

        return $this;
    }

    public function getUserIdentities(): ?array
    {
        return $this->userIdentities;
    }

    public function setUserIdentities(?array $userIdentities): self
    {
        $this->userIdentities = $userIdentities;

        return $this;
    }

    public function getBddIdentities(): ?array
    {
        return $this->bddIdentities;
    }

    public function setBddIdentities(?array $bddIdentities): self
    {
        $this->bddIdentities = $bddIdentities;

        return $this;
    }

    public function getInfos(): ?array
    {
        return $this->infos;
    }

    public function setInfos(?array $infos): self
    {
        $this->infos = $infos;

        return $this;
    }

    public function getCountAddress(): int
    {
        return $this->countAddress;
    }

    public function setCountAddress(int $countAddress): self
    {
        $this->countAddress = $countAddress;

        return $this;
    }

    public function getReplyTo(): ?string
    {
        return $this->replyTo;
    }

    public function setReplyTo(?string $replyTo): self
    {
        $this->replyTo = $replyTo;

        return $this;
    }

    public function getPriority(): ?int
    {
        return $this->priority;
    }

    public function setPriority(?int $priority): self
    {
        $this->priority = $priority;

        return $this;
    }

    public function getIsValidForSent(): bool
    {
        return $this->isValidForSent;
    }

    public function setIsValidForSent(bool $isValidForSent): self
    {
        $this->isValidForSent = $isValidForSent;

        return $this;
    }

    public function getState(): int
    {
        return $this->state;
    }

    public function setState(int $state): self
    {
        $this->state = $state;

        return $this;
    }

    public function getErrors(): ?array
    {
        return $this->errors;
    }

    public function setErrors(?array $errors): self
    {
        $this->errors = $errors;

        return $this;
    }

    public function getIsTest(): bool
    {
        return $this->isTest;
    }

    public function setIsTest(bool $isTest): self
    {
        $this->isTest = $isTest;

        return $this;
    }

    public function getIsTrash(): bool
    {
        return $this->isTrash;
    }

    public function setIsTrash(bool $isTrash): self
    {
        $this->isTrash = $isTrash;

        return $this;
    }

    public function getDateSubmit(): ?DateTimeInterface
    {
        return $this->dateSubmit;
    }

    public function setDateSubmit(?DateTimeInterface $dateSubmit): self
    {
        $this->dateSubmit = $dateSubmit;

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

    public function addCampaignLang(CampaignLang $campaignLang): self
    {
        if (!$this->campaignLangs->contains($campaignLang)) {
            $this->campaignLangs[] = $campaignLang;
            $campaignLang->setCampaign($this);
        }

        return $this;
    }

    public function removeCampaignLang(CampaignLang $campaignLang): self
    {
        if ($this->campaignLangs->contains($campaignLang)) {
            $this->campaignLangs->removeElement($campaignLang);
            // set the owning side to null (unless already changed)
            if ($campaignLang->getCampaign() === $this) {
                $campaignLang->setCampaign(null);
            }
        }

        return $this;
    }

    public function getCampaignCategory(): ?CampaignCategory
    {
        return $this->campaignCategory;
    }

    public function setCampaignCategory(?CampaignCategory $campaignCategory): self
    {
        $this->campaignCategory = $campaignCategory;

        return $this;
    }

    public function getMailFrom(): ?MailFrom
    {
        return $this->mailFrom;
    }

    public function setMailFrom(?MailFrom $mailFrom): self
    {
        $this->mailFrom = $mailFrom;

        return $this;
    }

    public function getStatisticsArray(): ?array
    {
        return $this->statisticsArray;
    }

    public function setStatisticsArray(?array $statisticsArray): Campaign
    {
        $this->statisticsArray = $statisticsArray;

        return $this;
    }


    /**
     * @return Collection|Statistic[]
     */
    public function getStatistics(): Collection|array
    {
        return $this->statistics;
    }

    public function addStatistic(Statistic $statistic): self
    {
        if (!$this->statistics->contains($statistic)) {
            $this->statistics[] = $statistic;
            $statistic->setCampaign($this);
        }

        return $this;
    }

    public function removeStatistic(Statistic $statistic): self
    {
        if ($this->statistics->contains($statistic)) {
            $this->statistics->removeElement($statistic);
            // set the owning side to null (unless already changed)
            if ($statistic->getCampaign() === $this) {
                $statistic->setCampaign(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Recipient[]
     */
    public function getRecipients(): Collection|array
    {
        return $this->recipients;
    }

    public function addRecipient(Recipient $recipient): self
    {
        if (!$this->recipients->contains($recipient)) {
            $this->recipients[] = $recipient;
            $recipient->setCampaign($this);
        }

        return $this;
    }

    public function removeRecipient(Recipient $recipient): self
    {
        if ($this->recipients->contains($recipient)) {
            $this->recipients->removeElement($recipient);
            // set the owning side to null (unless already changed)
            if ($recipient->getCampaign() === $this) {
                $recipient->setCampaign(null);
            }
        }

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    /** @deprecated */
    public function getDomain(): ?Domain
    {
        return $this->domain;
    }

    /** @deprecated */
    public function setDomain(?Domain $domain): self
    {
        $this->domain = $domain;

        return $this;
    }

    public function getModelNewsletter(): ?ModelNewsletter
    {
        return $this->modelNewsletter;
    }

    public function setModelNewsletter(?ModelNewsletter $modelNewsletter): self
    {
        $this->modelNewsletter = $modelNewsletter;

        return $this;
    }
}
