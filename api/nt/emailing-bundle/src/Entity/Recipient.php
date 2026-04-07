<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\RecipientRepository;
use Nicotec\EmailingBundle\Util\RandomizerEngine;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    shortName: 'ntemRecipient',
    normalizationContext: ['groups' => ['recipient:read']],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(SearchFilter::class, properties: ['campaign' => 'exact'])]
#[ApiFilter(OrderFilter::class, properties: ['email' => 'asc'])]
#[ApiFilter(BooleanFilter::class, properties: [
    'isSend',
    'isRead',
    'isUnsubscribed',
    'isComplaint',
    'isClicked',
])]
#[ORM\Table(name: 'ntem_recipient')]
#[ORM\Entity(repositoryClass: RecipientRepository::class)]
#[ORM\Index(columns: ["id_old"])]
#[ORM\Index(columns: ["email"])]
#[ORM\HasLifecycleCallbacks]
class Recipient
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    #[Groups(['recipient:read'])]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $modelName = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $modelId = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, unique: true, nullable: true)]
    protected ?string $slug = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $email;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $firstname = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $lastname = null;

    /**
     * @deprecated Car on fait une requête à jour à la place pour trouver les infos
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $bddIdentities = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $priority = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isVip = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $vipDescription = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isSend = false;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $sendTry = 0;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $sendInfo = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isAccepted = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isRejected = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isDelivered = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isFailed = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isOpened = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isClicked = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isUnsubscribed = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isComplaint = false;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isRead = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $webIsGeoIp = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webBrowser = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webBrowserVersion = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webBrowserLanguage = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webPlatform = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $webIsMobile = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $webIsProxy = false;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 8, nullable: true)]
    protected ?float $webLatitude = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 11, scale: 8, nullable: true)]
    protected ?float $webLongitude = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webCountryCode = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webContinentCode = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webRegion = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webRegionName = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webCity = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $webZipcode = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateSend = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateRead = null;

    #[Groups(['recipient:read'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateUnsubscribed = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\OneToMany(mappedBy: 'recipient', targetEntity: 'LinkClick', orphanRemoval: true)]
    protected Collection $linkClicks;

    #[ORM\ManyToOne(targetEntity: 'Campaign', inversedBy: 'recipients')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Campaign $campaign;

    #[ORM\ManyToOne(targetEntity: 'Bounce', inversedBy: 'recipients')]
    protected ?Bounce $bounce = null;

    #[ORM\OneToMany(mappedBy: 'recipient', targetEntity: 'RecipientReturn', orphanRemoval: true)]
    protected Collection $recipientReturns;

    public function __construct()
    {
        $this->linkClicks = new ArrayCollection();
        $this->recipientReturns = new ArrayCollection();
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

    /**
     * @deprecated
     * @todo supprimer tous les setId
     */
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getModelName(): ?string
    {
        return $this->modelName;
    }

    public function setModelName(?string $modelName): self
    {
        $this->modelName = $modelName;

        return $this;
    }

    public function getModelId(): ?string
    {
        return $this->modelId;
    }

    public function setModelId(?string $modelId): self
    {
        $this->modelId = $modelId;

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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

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

    /**
     * @deprecated
     */
    public function getBddIdentities(): ?array
    {
        return $this->bddIdentities;
    }

    /**
     * @deprecated
     */
    public function setBddIdentities(?array $bddIdentities): self
    {
        $this->bddIdentities = $bddIdentities;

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

    public function getPriority(): ?int
    {
        return $this->priority;
    }

    public function setPriority(?int $priority): self
    {
        $this->priority = $priority;

        return $this;
    }

    public function getIsVip(): ?bool
    {
        return $this->isVip;
    }

    public function setIsVip(?bool $isVip): self
    {
        $this->isVip = $isVip;

        return $this;
    }

    public function getVipDescription(): ?string
    {
        return $this->vipDescription;
    }

    public function setVipDescription(?string $vipDescription): self
    {
        $this->vipDescription = $vipDescription;

        return $this;
    }

    public function getIsSend(): ?bool
    {
        return $this->isSend;
    }

    public function setIsSend(?bool $isSend): self
    {
        $this->isSend = $isSend;

        return $this;
    }

    public function getSendTry(): int
    {
        return $this->sendTry;
    }

    public function setSendTry(?int $sendTry): self
    {
        $this->sendTry = $sendTry;

        return $this;
    }

    public function getSendInfo(): ?string
    {
        return $this->sendInfo;
    }

    public function setSendInfo(?string $sendInfo): self
    {
        $this->sendInfo = $sendInfo;

        return $this;
    }

    public function getIsAccepted(): ?bool
    {
        return $this->isAccepted;
    }

    public function setIsAccepted(?bool $isAccepted): self
    {
        $this->isAccepted = $isAccepted;

        return $this;
    }

    public function getIsRejected(): ?bool
    {
        return $this->isRejected;
    }

    public function setIsRejected(?bool $isRejected): self
    {
        $this->isRejected = $isRejected;

        return $this;
    }

    public function getIsDelivered(): ?bool
    {
        return $this->isDelivered;
    }

    public function setIsDelivered(?bool $isDelivered): self
    {
        $this->isDelivered = $isDelivered;

        return $this;
    }

    public function getIsFailed(): ?bool
    {
        return $this->isFailed;
    }

    public function setIsFailed(?bool $isFailed): self
    {
        $this->isFailed = $isFailed;

        return $this;
    }

    public function getIsOpened(): ?bool
    {
        return $this->isOpened;
    }

    public function setIsOpened(?bool $isOpened): self
    {
        $this->isOpened = $isOpened;

        return $this;
    }

    public function getIsClicked(): ?bool
    {
        return $this->isClicked;
    }

    public function setIsClicked(?bool $isClicked): self
    {
        $this->isClicked = $isClicked;

        return $this;
    }

    public function getIsUnsubscribed(): ?bool
    {
        return $this->isUnsubscribed;
    }

    public function setIsUnsubscribed(?bool $isUnsubscribed): self
    {
        $this->isUnsubscribed = $isUnsubscribed;

        return $this;
    }

    public function getIsComplaint(): ?bool
    {
        return $this->isComplaint;
    }

    public function setIsComplaint(?bool $isComplaint): self
    {
        $this->isComplaint = $isComplaint;

        return $this;
    }

    public function getIsRead(): ?bool
    {
        return $this->isRead;
    }

    public function setIsRead(?bool $isRead): self
    {
        $this->isRead = $isRead;

        return $this;
    }

    public function getWebIsGeoIp(): ?bool
    {
        return $this->webIsGeoIp;
    }

    public function setWebIsGeoIp(?bool $webIsGeoIp): self
    {
        $this->webIsGeoIp = $webIsGeoIp;

        return $this;
    }

    public function getWebBrowser(): ?string
    {
        return $this->webBrowser;
    }

    public function setWebBrowser(?string $webBrowser): self
    {
        $this->webBrowser = $webBrowser;

        return $this;
    }

    public function getWebBrowserVersion(): ?string
    {
        return $this->webBrowserVersion;
    }

    public function setWebBrowserVersion(?string $webBrowserVersion): self
    {
        $this->webBrowserVersion = $webBrowserVersion;

        return $this;
    }

    public function getWebBrowserLanguage(): ?string
    {
        return $this->webBrowserLanguage;
    }

    public function setWebBrowserLanguage(?string $webBrowserLanguage): self
    {
        $this->webBrowserLanguage = $webBrowserLanguage;

        return $this;
    }

    public function getWebPlatform(): ?string
    {
        return $this->webPlatform;
    }

    public function setWebPlatform(?string $webPlatform): self
    {
        $this->webPlatform = $webPlatform;

        return $this;
    }

    public function getWebIsMobile(): ?bool
    {
        return $this->webIsMobile;
    }

    public function setWebIsMobile(?bool $webIsMobile): self
    {
        $this->webIsMobile = $webIsMobile;

        return $this;
    }

    public function getWebIsProxy(): ?bool
    {
        return $this->webIsProxy;
    }

    public function setWebIsProxy(?bool $webIsProxy): self
    {
        $this->webIsProxy = $webIsProxy;

        return $this;
    }

    public function getWebLatitude(): ?float
    {
        return $this->webLatitude;
    }

    public function setWebLatitude(?float $webLatitude): self
    {
        $this->webLatitude = $webLatitude;

        return $this;
    }

    public function getWebLongitude(): ?float
    {
        return $this->webLongitude;
    }

    public function setWebLongitude(?float $webLongitude): self
    {
        $this->webLongitude = $webLongitude;

        return $this;
    }

    public function getWebCountryCode(): ?string
    {
        return $this->webCountryCode;
    }

    public function setWebCountryCode(?string $webCountryCode): self
    {
        $this->webCountryCode = $webCountryCode;

        return $this;
    }

    public function getWebContinentCode(): ?string
    {
        return $this->webContinentCode;
    }

    public function setWebContinentCode(?string $webContinentCode): self
    {
        $this->webContinentCode = $webContinentCode;

        return $this;
    }

    public function getWebRegion(): ?string
    {
        return $this->webRegion;
    }

    public function setWebRegion(?string $webRegion): self
    {
        $this->webRegion = $webRegion;

        return $this;
    }

    public function getWebRegionName(): ?string
    {
        return $this->webRegionName;
    }

    public function setWebRegionName(?string $webRegionName): self
    {
        $this->webRegionName = $webRegionName;

        return $this;
    }

    public function getWebCity(): ?string
    {
        return $this->webCity;
    }

    public function setWebCity(?string $webCity): self
    {
        $this->webCity = $webCity;

        return $this;
    }

    public function getWebZipcode(): ?string
    {
        return $this->webZipcode;
    }

    public function setWebZipcode(?string $webZipcode): self
    {
        $this->webZipcode = $webZipcode;

        return $this;
    }

    public function getDateSend(): ?DateTimeInterface
    {
        return $this->dateSend;
    }

    public function setDateSend(?DateTimeInterface $dateSend): self
    {
        $this->dateSend = $dateSend;

        return $this;
    }

    public function getDateRead(): ?DateTimeInterface
    {
        return $this->dateRead;
    }

    public function setDateRead(?DateTimeInterface $dateRead): self
    {
        $this->dateRead = $dateRead;

        return $this;
    }

    public function getDateUnsubscribed(): ?DateTimeInterface
    {
        return $this->dateUnsubscribed;
    }

    public function setDateUnsubscribed(?DateTimeInterface $dateUnsubscribed): self
    {
        $this->dateUnsubscribed = $dateUnsubscribed;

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

    /**
     * @return Collection|LinkClick[]
     */
    public function getLinkClicks(): Collection|array
    {
        return $this->linkClicks;
    }

    public function addLinkClick(LinkClick $linkClick): self
    {
        if (!$this->linkClicks->contains($linkClick)) {
            $this->linkClicks[] = $linkClick;
            $linkClick->setRecipient($this);
        }

        return $this;
    }

    public function removeLinkClick(LinkClick $linkClick): self
    {
        if ($this->linkClicks->contains($linkClick)) {
            $this->linkClicks->removeElement($linkClick);
            // set the owning side to null (unless already changed)
            if ($linkClick->getRecipient() === $this) {
                $linkClick->setRecipient(null);
            }
        }

        return $this;
    }

    public function getCampaign(): ?Campaign
    {
        return $this->campaign;
    }

    public function setCampaign(?Campaign $campaign): self
    {
        $this->campaign = $campaign;

        return $this;
    }

    public function getBounce(): ?Bounce
    {
        return $this->bounce;
    }

    public function setBounce(?Bounce $bounce): self
    {
        $this->bounce = $bounce;

        return $this;
    }

    /**
     * @return Collection|RecipientReturn[]
     */
    public function getRecipientReturns(): Collection|array
    {
        return $this->recipientReturns;
    }

    public function addRecipientReturn(RecipientReturn $recipientReturn): self
    {
        if (!$this->recipientReturns->contains($recipientReturn)) {
            $this->recipientReturns[] = $recipientReturn;
            $recipientReturn->setRecipient($this);
        }

        return $this;
    }

    public function removeRecipientReturn(RecipientReturn $recipientReturn): self
    {
        if ($this->recipientReturns->contains($recipientReturn)) {
            $this->recipientReturns->removeElement($recipientReturn);
            // set the owning side to null (unless already changed)
            if ($recipientReturn->getRecipient() === $this) {
                $recipientReturn->setRecipient(null);
            }
        }

        return $this;
    }
}
