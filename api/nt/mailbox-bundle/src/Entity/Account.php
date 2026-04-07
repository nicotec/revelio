<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\AccountRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'ntmbAccount',
    normalizationContext: ['groups' => ['account:preview']],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(BooleanFilter::class, properties: ['isTrash'])]
#[ORM\Table(name: 'ntmb_account')]
#[ORM\Entity(repositoryClass: AccountRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Account
{
    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['account:preview', 'email:preview'])]
    #[Assert\Email]
    #[ORM\Column(type: Types::STRING)]
    protected string $address;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $firstname = null;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $lastname = null;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $connectType = null;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $connectSetup = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $login = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $password = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $clientId = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $clientSecret = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $tenantId = null;

    #[ORM\Column(type: Types::STRING, length: 45, nullable: true)]
    protected ?string $serverEncoding = 'UTF-8';

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isActive = false;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    protected ?string $color = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $options = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTrash = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isConnectError = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $connectErrorMessage = null;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['account:preview', 'email:preview'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\OneToMany(mappedBy: 'account', targetEntity: 'Signature')]
    protected Collection $signatures;

    #[ORM\OneToMany(mappedBy: 'account', targetEntity: 'Email')]
    protected Collection $emails;

    #[ORM\OneToMany(mappedBy: 'account', targetEntity: 'Label')]
    protected Collection $labels;

    public function __construct()
    {
        $this->signatures = new ArrayCollection();
        $this->emails = new ArrayCollection();
        $this->labels = new ArrayCollection();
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

    #[Groups(['account:preview', 'email:preview', 'email:view'])]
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

    #[Groups(['account:preview', 'email:preview', 'email:view'])]
    public function getAddress(): string
    {
        return $this->address;
    }

    public function setAddress(string $address): self
    {
        $this->address = strtolower($address);

        return $this;
    }

    #[Groups(['account:preview', 'email:preview', 'email:view'])]
    public function getAddressName(): ?string
    {
        if (strlen($name = trim($this->firstname . ' ' . $this->lastname)) > 0) {
            return $name;
        }

        return null;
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

    #[Groups(['account:preview', 'email:preview', 'email:view'])]
    public function getDenomination(): ?string
    {
        if ($this->firstname || $this->lastname) {
            return $this->firstname . ($this->lastname ? ' ' . $this->lastname : null);
        }

        return $this->address;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getConnectType(): ?string
    {
        return $this->connectType;
    }

    public function setConnectType(?string $connectType): self
    {
        $this->connectType = $connectType;

        return $this;
    }

    public function getConnectSetup(): ?array
    {
        return $this->connectSetup;
    }

    public function setConnectSetup(?array $connectSetup): self
    {
        $this->connectSetup = $connectSetup;

        return $this;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): self
    {
        $this->login = $login;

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

    public function getClientId(): ?string
    {
        return $this->clientId;
    }

    public function setClientId(?string $clientId): Account
    {
        $this->clientId = $clientId;

        return $this;
    }

    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }

    public function setClientSecret(?string $clientSecret): Account
    {
        $this->clientSecret = $clientSecret;

        return $this;
    }

    public function getTenantId(): ?string
    {
        return $this->tenantId;
    }

    public function setTenantId(?string $tenantId): Account
    {
        $this->tenantId = $tenantId;

        return $this;
    }

    public function getServerEncoding(): ?string
    {
        return $this->serverEncoding;
    }

    public function setServerEncoding(?string $serverEncoding): self
    {
        $this->serverEncoding = $serverEncoding;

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

    #[Groups(['account:preview', 'email:preview', 'email:view'])]
    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    public function getOptions(): ?array
    {
        return $this->options;
    }

    public function setOptions(?array $options): self
    {
        $this->options = $options;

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

    public function getIsConnectError(): bool
    {
        return $this->isConnectError;
    }

    public function setIsConnectError(bool $isConnectError): self
    {
        $this->isConnectError = $isConnectError;

        return $this;
    }

    public function getConnectErrorMessage(): ?string
    {
        return $this->connectErrorMessage;
    }

    public function setConnectErrorMessage(?string $connectErrorMessage): self
    {
        $this->connectErrorMessage = $connectErrorMessage;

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
     * @return Collection|Signature[]
     */
    public function getSignatures(): Collection|array
    {
        return $this->signatures;
    }

    public function addSignature(Signature $signature): self
    {
        if (!$this->signatures->contains($signature)) {
            $this->signatures[] = $signature;
            $signature->setAccount($this);
        }

        return $this;
    }

    public function removeSignature(Signature $signature): self
    {
        if ($this->signatures->contains($signature)) {
            $this->signatures->removeElement($signature);
            // set the owning side to null (unless already changed)
            if ($signature->getAccount() === $this) {
                $signature->setAccount(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Email[]
     */
    public function getEmails(): Collection|array
    {
        return $this->emails;
    }

    public function addEmail(Email $email): self
    {
        if (!$this->emails->contains($email)) {
            $this->emails[] = $email;
            $email->setAccount($this);
        }

        return $this;
    }

    public function removeEmail(Email $email): self
    {
        if ($this->emails->contains($email)) {
            $this->emails->removeElement($email);
            // set the owning side to null (unless already changed)
            if ($email->getAccount() === $this) {
                $email->setAccount(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection|Label[]
     */
    public function getLabels(): Collection|array
    {
        return $this->labels;
    }

    public function addLabel(Label $label): self
    {
        if (!$this->labels->contains($label)) {
            $this->labels[] = $label;
            $label->setAccount($this);
        }

        return $this;
    }

    public function removeLabel(Label $label): self
    {
        if ($this->labels->contains($label)) {
            $this->labels->removeElement($label);
            // set the owning side to null (unless already changed)
            if ($label->getAccount() === $this) {
                $label->setAccount(null);
            }
        }

        return $this;
    }
}
