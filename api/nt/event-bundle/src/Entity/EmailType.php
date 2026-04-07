<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Nicotec\EventBundle\Repository\EmailTypeRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(
    shortName: 'nteventEmailType',
    normalizationContext: ['skip_null_values' => false, 'groups' => ['email_type:read']],
)]
#[ORM\Table(name: 'ntevent_email_type')]
#[ORM\Entity(repositoryClass: EmailTypeRepository::class)]
class EmailType
{
    const user_registration = 'user_registration';
    const user_justificatory = 'user_justificatory';
    const user_validation = 'user_validation';
    const user_password_reminder = 'user_password_reminder';
    const user_event_preregistration = 'user_event_preregistration';
    const user_event_registration = 'user_event_registration';
    const user_event_validation = 'user_event_validation';
    const user_event_refuse = 'user_event_refuse';
    const user_event_confirmation = 'user_event_confirmation';
    const user_event_withdraw = 'user_event_withdraw';
    const user_account_deactivated = 'user_account_deactivated';
    const user_account_delete = 'user_account_delete';
    const admin_user_registration = 'admin_user_registration';
    const admin_event_registration_start = 'admin_event_registration_start';
    const admin_event_registration_end = 'admin_event_registration_end';
    const admin_event_registration_full = 'admin_event_registration_full';

    const SLUGS = [
        self::user_registration,
        self::user_justificatory,
        self::user_validation,
        self::user_password_reminder,
        self::user_event_preregistration,
        self::user_event_registration,
        self::user_event_validation,
        self::user_event_refuse,
        self::user_event_confirmation,
        self::user_event_withdraw,
        self::user_account_deactivated,
        self::user_account_delete,
        self::admin_user_registration,
        self::admin_event_registration_start,
        self::admin_event_registration_end,
        self::admin_event_registration_full,
    ];

    #[Groups(['email_type:read', 'email:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['email_type:read', 'email:read'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $slug;

    #[Groups(['email_type:read', 'email:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    #[Groups(['email_type:read', 'email:read'])]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?string $num = null;

    #[Groups(['email_type:read'])]
    #[ORM\OneToMany(mappedBy: 'emailType', targetEntity: Email::class)]
    protected Collection $emails;

    public function __construct()
    {
        $this->emails = new ArrayCollection();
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

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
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

    public function getNum(): ?string
    {
        return $this->num;
    }

    public function setNum(?string $num): self
    {
        $this->num = $num;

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
            $email->setEmailType($this);
        }

        return $this;
    }

    public function removeEmail(Email $email): self
    {
        if ($this->emails->contains($email)) {
            $this->emails->removeElement($email);
            // set the owning side to null (unless already changed)
            if ($email->getEmailType() === $this) {
                $email->setEmailType(null);
            }
        }

        return $this;
    }
}
