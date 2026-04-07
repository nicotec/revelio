<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\BounceRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemBounce')]
#[Get(security: "is_granted('BOUNCE_READ', object)")]
#[GetCollection(security: "is_granted('BOUNCE_READ', object)")]
#[Put(security: "is_granted('BOUNCE_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('BOUNCE_CREATE', object)")]
#[Delete(security: "is_granted('BOUNCE_DELETE', object)")]
#[ApiFilter(OrderFilter::class, properties: ['updated' => 'desc'])]
#[ORM\Table(name: 'ntem_bounce')]
#[ORM\Entity(repositoryClass: BounceRepository::class)]
#[ORM\Index(columns: ["email"], name: "emailx")]
#[ORM\HasLifecycleCallbacks]
class Bounce
{
    const TO_STRING_FIELD = 'email';

    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING)]
    protected string $email;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $code = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $error = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $statusInfo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $subject = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $textPlain = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $textHtml = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $finalRecipients = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateReceived = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isComplaint = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isStandBy = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isWhitelist = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isToUpdateBdd = false;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[ORM\ManyToOne(targetEntity: 'Domain')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Domain $domain = null;

    #[ORM\OneToMany(mappedBy: 'bounce', targetEntity: 'Recipient')]
    protected Collection $recipients;

    public function __construct()
    {
        $this->recipients = new ArrayCollection();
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

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail($email): self
    {
        $this->email = $email;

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

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): self
    {
        $this->error = $error;

        return $this;
    }

    public function getStatusInfo(): ?string
    {
        return $this->statusInfo;
    }

    public function setStatusInfo(?string $statusInfo): self
    {
        $this->statusInfo = $statusInfo;

        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject($subject): self
    {
        $this->subject = $subject;

        return $this;
    }

    public function getTextPlain(): ?string
    {
        return $this->textPlain;
    }

    public function setTextPlain($textPlain): self
    {
        $this->textPlain = $textPlain;

        return $this;
    }

    public function getTextHtml(): ?string
    {
        return $this->textHtml;
    }

    public function setTextHtml(?string $textHtml): self
    {
        $this->textHtml = $textHtml;

        return $this;
    }

    public function getFinalRecipients(): ?array
    {
        return $this->finalRecipients;
    }

    public function setFinalRecipients(?array $finalRecipients): self
    {
        $this->finalRecipients = $finalRecipients;

        return $this;
    }

    public function getDateReceived(): ?DateTimeInterface
    {
        return $this->dateReceived;
    }

    public function setDateReceived(?DateTimeInterface $dateReceived): self
    {
        $this->dateReceived = $dateReceived;

        return $this;
    }

    public function getIsComplaint(): bool
    {
        return $this->isComplaint;
    }

    public function setIsComplaint(bool $isComplaint): self
    {
        $this->isComplaint = $isComplaint;

        return $this;
    }

    public function getIsStandBy(): bool
    {
        return $this->isStandBy;
    }

    public function setIsStandBy(bool $isStandBy): self
    {
        $this->isStandBy = $isStandBy;

        return $this;
    }

    public function getIsWhitelist(): bool
    {
        return $this->isWhitelist;
    }

    public function setIsWhitelist(bool $isWhitelist): self
    {
        $this->isWhitelist = $isWhitelist;

        return $this;
    }

    public function getIsToUpdateBdd(): bool
    {
        return $this->isToUpdateBdd;
    }

    public function setIsToUpdateBdd(bool $isToUpdateBdd): self
    {
        $this->isToUpdateBdd = $isToUpdateBdd;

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

    public function getDomain(): ?Domain
    {
        return $this->domain;
    }

    public function setDomain(?Domain $domain): self
    {
        $this->domain = $domain;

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
            $recipient->setBounce($this);
        }

        return $this;
    }

    public function removeRecipient(Recipient $recipient): self
    {
        if ($this->recipients->contains($recipient)) {
            $this->recipients->removeElement($recipient);
            // set the owning side to null (unless already changed)
            if ($recipient->getBounce() === $this) {
                $recipient->setBounce(null);
            }
        }

        return $this;
    }
}
