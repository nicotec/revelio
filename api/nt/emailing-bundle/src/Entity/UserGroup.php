<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\UserGroupRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemUserGroup')]
#[ApiFilter(SearchFilter::class, properties: ['slug'])]
#[ORM\Table(name: 'ntem_user_group')]
#[ORM\Entity(repositoryClass: UserGroupRepository::class)]
#[ORM\HasLifecycleCallbacks]
class UserGroup
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, unique: true)]
    protected string $slug;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $companyName = null;

    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    protected ?string $color = null;

    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $languageDefault = 'en';

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $languagesAvailable = ['en'];

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isNotifyFinishedCampaign = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $addressFinishedCampaign = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isConsent = false;

    /** @deprecated */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $actionnaireOldId = 0;

    /** @deprecated */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $investisseurOldId = 0;

    /** @deprecated */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $journalisteOldId = 0;

    /** @deprecated */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $managementOldId = 0;

    /** @deprecated */
    #[ORM\Column(type: Types::INTEGER)]
    protected int $tpiOldId = 0;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\OneToMany(mappedBy: 'userGroup', targetEntity: 'User')]
    protected Collection $users;

    #[ORM\OneToMany(mappedBy: 'userGroup', targetEntity: 'Domain', orphanRemoval: true)]
    protected Collection $domains;

    #[ORM\OneToMany(mappedBy: 'userGroup', targetEntity: 'MailFrom', orphanRemoval: true)]
    protected Collection $mailFroms;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->domains = new ArrayCollection();
        $this->mailFroms = new ArrayCollection();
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

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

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

    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }

    public function setCompanyName(?string $companyName): self
    {
        $this->companyName = $companyName;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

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

    public function getIsNotifyFinishedCampaign(): bool
    {
        return $this->isNotifyFinishedCampaign;
    }

    public function setIsNotifyFinishedCampaign(bool $isNotifyFinishedCampaign): self
    {
        $this->isNotifyFinishedCampaign = $isNotifyFinishedCampaign;

        return $this;
    }

    public function getAddressFinishedCampaign(): ?string
    {
        return $this->addressFinishedCampaign;
    }

    public function setAddressFinishedCampaign($addressFinishedCampaign): self
    {
        $this->addressFinishedCampaign = $addressFinishedCampaign;

        return $this;
    }

    public function getIsConsent(): bool
    {
        return $this->isConsent;
    }

    public function setIsConsent(bool $isConsent): self
    {
        $this->isConsent = $isConsent;

        return $this;
    }

    /** @deprecated */
    public function getActionnaireOldId(): ?int
    {
        return $this->actionnaireOldId;
    }

    /** @deprecated */
    public function setActionnaireOldId(int $actionnaireOldId): self
    {
        $this->actionnaireOldId = $actionnaireOldId;

        return $this;
    }

    /** @deprecated */
    public function getInvestisseurOldId(): ?int
    {
        return $this->investisseurOldId;
    }

    /** @deprecated */
    public function setInvestisseurOldId(int $investisseurOldId): self
    {
        $this->investisseurOldId = $investisseurOldId;

        return $this;
    }

    /** @deprecated */
    public function getJournalisteOldId(): ?int
    {
        return $this->journalisteOldId;
    }

    /** @deprecated */
    public function setJournalisteOldId(int $journalisteOldId): self
    {
        $this->journalisteOldId = $journalisteOldId;

        return $this;
    }

    /** @deprecated */
    public function getManagementOldId(): ?int
    {
        return $this->managementOldId;
    }

    /** @deprecated */
    public function setManagementOldId(int $managementOldId): self
    {
        $this->managementOldId = $managementOldId;

        return $this;
    }

    /** @deprecated */
    public function getTpiOldId(): ?int
    {
        return $this->tpiOldId;
    }

    /** @deprecated */
    public function setTpiOldId(int $tpiOldId): self
    {
        $this->tpiOldId = $tpiOldId;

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
     * @return Collection|User[]
     */
    public function getUsers(): Collection|array
    {
        return $this->users;
    }

    public function addUser(User $user): self
    {
        if (!$this->users->contains($user)) {
            $this->users[] = $user;
            $user->setUserGroup($this);
        }

        return $this;
    }

    public function removeUser(User $user): self
    {
        if ($this->users->contains($user)) {
            $this->users->removeElement($user);
            // set the owning side to null (unless already changed)
            if ($user->getUserGroup() === $this) {
                $user->setUserGroup(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Domain[]
     */
    public function getDomains(): Collection|array
    {
        return $this->domains;
    }

    public function addDomain(Domain $domain): self
    {
        if (!$this->domains->contains($domain)) {
            $this->domains[] = $domain;
            $domain->setUserGroup($this);
        }

        return $this;
    }

    public function removeDomain(Domain $domain): self
    {
        if ($this->domains->contains($domain)) {
            $this->domains->removeElement($domain);
            // set the owning side to null (unless already changed)
            if ($domain->getUserGroup() === $this) {
                $domain->setUserGroup(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|MailFrom[]
     */
    public function getMailFroms(): Collection|array
    {
        return $this->mailFroms;
    }

    public function addMailFrom(MailFrom $mailFrom): self
    {
        if (!$this->mailFroms->contains($mailFrom)) {
            $this->mailFroms[] = $mailFrom;
            $mailFrom->setUserGroup($this);
        }

        return $this;
    }

    public function removeMailFrom(MailFrom $mailFrom): self
    {
        if ($this->mailFroms->contains($mailFrom)) {
            $this->mailFroms->removeElement($mailFrom);
            // set the owning side to null (unless already changed)
            if ($mailFrom->getUserGroup() === $this) {
                $mailFrom->setUserGroup(null);
            }
        }

        return $this;
    }
}
