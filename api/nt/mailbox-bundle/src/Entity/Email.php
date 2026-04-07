<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter\BooleanFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Html2Text\Html2Text;
use Nicotec\MailboxBundle\Doctrine\Filter\EmailTypeBoxFilter;
use Nicotec\MailboxBundle\Repository\EmailRepository;
use Nicotec\MailboxBundle\Services\Directory;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    shortName: 'ntmbEmail',
    normalizationContext: ['groups' => ['email:preview']],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[Get(
    security: "is_granted('MAILBOX_ACCESS', object)"
)]
#[GetCollection(
    security: "is_granted('MAILBOX_ACCESS', object)"
)]
#[ApiFilter(BooleanFilter::class)]
#[ApiFilter(EmailTypeBoxFilter::class, properties: ['typeBox' => 'inbox'])]
//#[ApiFilter(SearchFilter::class, properties: ['account.id' => 'exact'])]
#[ApiFilter(DateFilter::class)]
#[ORM\Table(name: 'ntmb_email')]
#[ORM\Entity(repositoryClass: EmailRepository::class)]
#[ORM\HasLifecycleCallbacks]
//#[ORM\EntityListeners(['Nicotec\MailboxBundle\EventListener\EmailOrmEvent::class'])]
class Email
{
    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $originIdOld = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?int $externalId = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $fromAddress;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $fromName;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $toAddresses = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $subject = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::STRING, length: 3, nullable: true)]
    protected ?string $language = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $htmlBody = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $textBody = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $ccs = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $bccs = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $replyTo = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $priority = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isRead = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateRead = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isSend = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateSend = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isSnoozed = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateSnoozed = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isSent = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isReplyAll = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isForward = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isArchive = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    /** @deprecated */
    protected bool $isDraft = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isFavorite = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isImportant = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isSpam = false;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $spamInfos = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isTrash = false;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateReceived = null;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $updated;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\ManyToMany(targetEntity: 'Label', inversedBy: 'emails')]
    #[ORM\JoinTable(name: 'ntmb_email_label')]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    protected Collection $labels;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\OneToMany(mappedBy: 'email', targetEntity: 'EmailAttachment', orphanRemoval: true)]
    protected Collection $emailAttachments;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\ManyToOne(targetEntity: 'Account', inversedBy: 'emails')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Account $account;

    #[Groups(['email:preview', 'email:view'])]
    #[ORM\ManyToOne(targetEntity: 'Email')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Email $emailOrigin = null;

    public function __construct()
    {
        $this->labels = new ArrayCollection();
        $this->emailAttachments = new ArrayCollection();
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

    public function getIdOld(): ?int
    {
        return $this->idOld;
    }

    public function setIdOld(?int $idOld): self
    {
        $this->idOld = $idOld;

        return $this;
    }

    public function getOriginIdOld(): ?int
    {
        return $this->originIdOld;
    }

    public function setOriginIdOld($originIdOld): self
    {
        $this->originIdOld = $originIdOld;

        return $this;
    }

    public function getExternalId(): ?int
    {
        return $this->externalId;
    }

    public function setExternalId(?int $externalId): self
    {
        $this->externalId = $externalId;

        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;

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

    public function getFromAddress(): ?string
    {
        return $this->fromAddress;
    }

    public function setFromAddress(?string $fromAddress): self
    {
        $this->fromAddress = $fromAddress;

        return $this;
    }

    public function getFromName(): ?string
    {
        return $this->fromName;
    }

    public function setFromName(?string $fromName): self
    {
        $this->fromName = $fromName;

        return $this;
    }

    public function getToAddresses(): ?array
    {
        return $this->toAddresses;
    }

    public function setToAddresses(?array $toAddresses): self
    {
        $this->toAddresses = $toAddresses;

        return $this;
    }

    public function getHtmlBody(): ?string
    {
        return $this->htmlBody;
    }

    public function setHtmlBody(?string $htmlBody): self
    {
        $this->htmlBody = $htmlBody;

        return $this;
    }

    public function getTextBody(): ?string
    {
        return $this->textBody;
    }

    public function setTextBody(?string $textBody): self
    {
        $this->textBody = $textBody;

        return $this;
    }

    public function getCcs(): ?array
    {
        return $this->ccs;
    }

    public function setCcs(?array $ccs): self
    {
        $this->ccs = $ccs;

        return $this;
    }

    public function getBccs(): ?array
    {
        return $this->bccs;
    }

    public function setBccs(?array $bccs): self
    {
        $this->bccs = $bccs;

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

    public function getIsRead(): bool
    {
        return $this->isRead;
    }

    public function setIsRead(bool $isRead): self
    {
        $this->isRead = $isRead;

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

    public function getIsSend(): bool
    {
        return $this->isSend;
    }

    public function setIsSend(bool $isSend): self
    {
        $this->isSend = $isSend;

        return $this;
    }

    public function getDateSend(): ?DateTimeInterface
    {
        return $this->dateSend;
    }

    public function setDateSend(DateTimeInterface $dateSend): self
    {
        $this->dateSend = $dateSend;

        return $this;
    }

    public function getIsSnoozed(): bool
    {
        return $this->isSnoozed;
    }

    public function setIsSnoozed(bool $isSnoozed): self
    {
        $this->isSnoozed = $isSnoozed;

        return $this;
    }

    public function getDateSnoozed(): ?DateTimeInterface
    {
        return $this->dateSnoozed;
    }

    public function setDateSnoozed(DateTimeInterface $dateSnoozed): self
    {
        $this->dateSnoozed = $dateSnoozed;

        return $this;
    }

    public function getIsSent(): bool
    {
        return $this->isSent;
    }

    public function setIsSent(bool $isSent): self
    {
        $this->isSent = $isSent;

        return $this;
    }

    public function getIsForward(): bool
    {
        return $this->isForward;
    }

    public function setIsForward(bool $isForward): self
    {
        $this->isForward = $isForward;

        return $this;
    }

    public function getIsReplyAll(): bool
    {
        return $this->isReplyAll;
    }

    public function setIsReplyAll(bool $isReplyAll): self
    {
        $this->isReplyAll = $isReplyAll;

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

    /** @deprecated */
    public function getIsDraft(): bool
    {
        return $this->isDraft;
    }

    /** @deprecated */
    public function setIsDraft(bool $isDraft): self
    {
        $this->isDraft = $isDraft;

        return $this;
    }

    public function getIsFavorite(): bool
    {
        return $this->isFavorite;
    }

    public function setIsFavorite(bool $isFavorite): self
    {
        $this->isFavorite = $isFavorite;

        return $this;
    }

    public function getIsImportant(): bool
    {
        return $this->isImportant;
    }

    public function setIsImportant(bool $isImportant): self
    {
        $this->isImportant = $isImportant;

        return $this;
    }

    public function getIsSpam(): bool
    {
        return $this->isSpam;
    }

    public function setIsSpam(bool $isSpam): self
    {
        $this->isSpam = $isSpam;

        return $this;
    }

    public function getSpamInfos(): ?array
    {
        return $this->spamInfos;
    }

    public function setSpamInfos(?array $spamInfos): self
    {
        $this->spamInfos = $spamInfos;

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

    public function getDateReceived(): ?DateTimeInterface
    {
        return $this->dateReceived;
    }

    public function setDateReceived(?DateTimeInterface $dateReceived): self
    {
        $this->dateReceived = $dateReceived;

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
        }

        return $this;
    }

    public function removeLabel(Label $label): self
    {
        if ($this->labels->contains($label)) {
            $this->labels->removeElement($label);
        }

        return $this;
    }

    /**
     * @return Collection|EmailAttachment[]
     */
    public function getEmailAttachments(): Collection|array
    {
        return $this->emailAttachments;
    }

    public function addEmailAttachment(EmailAttachment $emailAttachment): self
    {
        if (!$this->emailAttachments->contains($emailAttachment)) {
            $this->emailAttachments[] = $emailAttachment;
            $emailAttachment->setEmail($this);
        }

        return $this;
    }

    public function removeEmailAttachment(EmailAttachment $emailAttachment): self
    {
        if ($this->emailAttachments->contains($emailAttachment)) {
            $this->emailAttachments->removeElement($emailAttachment);
            // set the owning side to null (unless already changed)
            if ($emailAttachment->getEmail() === $this) {
                $emailAttachment->setEmail(null);
            }
        }

        return $this;
    }

    public function getAccount(): Account
    {
        return $this->account;
    }

    public function setAccount(Account $account): self
    {
        $this->account = $account;

        return $this;
    }

    public function getEmailOrigin(): ?self
    {
        return $this->emailOrigin;
    }

    public function setEmailOrigin(?self $emailOrigin): self
    {
        $this->emailOrigin = $emailOrigin;

        return $this;
    }

    #[Groups(['email:preview', 'email:view'])]
    public function getBodyFilter(int $limit = 200): ?string
    {
        $text = (new Html2Text($this->getHtmlBody() ?? $this->getTextBody()))->getText();
        $text = mb_strcut(preg_replace(["/\r|\n/", "/[ \t]+/"], " ", $text), 0, $limit);
        $text = str_replace('&nbsp;', ' ', $text);

        return trim($text);
    }

    #[Groups(['email:preview', 'email:view'])]
    public function getTypeBox(): ?string
    {
        foreach (EmailRepository::queryBoxParams() as $typeBox => $params) {
            foreach ($params as $property => $value) {
                if ($this->$property != $value) {
                    break;
                }

                return $typeBox;
            }
        }

        return null;
    }

    #[Groups(['email:preview', 'email:view'])]
    public function getDirPartiel(): string
    {
        return Directory::getDirPartielEmail($this);
    }

    private function subjectFilterReplace(string $value = ''): string
    {
        $detect = '$ù*';

        $valueFilter = $detect . strtolower(trim($value));
        $valueNew = str_replace([$detect . 're: ', $detect . 'tr: ', $detect], '', $valueFilter);

        if (strlen($value) !== strlen($valueNew)) {
            return $this->subjectFilterReplace($valueNew);
        }

        return substr($this->subject, strlen($this->subject) - strlen($valueNew));
    }

    private function emailOriginFirst(Email $email): Email
    {
        if ($emailOrigin = $email->getEmailOrigin()) {
            return $this->emailOriginFirst($emailOrigin);
        }

        return $email;
    }

    private function emailAnswer(Email $email, int $a = 1): int
    {
        if ($emailOrigin = $email->getEmailOrigin()) {
            return $this->emailAnswer($emailOrigin, $a + 1);
        }

        return $a;
    }

    private function emailDraft(Email $email, int $count = 0, ?string $typeResponse = null): array
    {
        if ($emailOrigin = $email->getEmailOrigin()) {
            if ($emailOrigin->getIsSent() && $emailOrigin->getIsSend() && !$emailOrigin->getIsTrash()) {
                $typeResponse = $emailOrigin->getIsReplyAll() ? 'reAll' : ($emailOrigin->getIsForward() ? 'fwd' : 're');
                $count++;
            }

            return $this->emailDraft($emailOrigin, $count, $typeResponse);
        }

        return [
            'count' => $count,
            'typeResponse' => $typeResponse,
        ];
    }

    #[Groups(['email:preview', 'email:view'])]
    public function getSubjectFilter(): string
    {
        return $this->subjectFilterReplace($this->emailOriginFirst($this)->getSubject());
    }

    #[Groups(['email:preview', 'email:view'])]
    public function getNbEmailAnswer(): int
    {
        return $this->emailAnswer($this);
    }

    #[Groups(['email:preview', 'email:view'])]
    public function getEmailDrafts(): array
    {
        return $this->emailDraft($this);
    }
}
