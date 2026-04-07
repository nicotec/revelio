<?php

namespace Nicotec\MailboxBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use DateTime;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\MailboxBundle\Repository\EmailAttachmentRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\String\ByteString;

#[ApiResource(shortName: 'ntmbEmailAttachment')]
#[ApiFilter(SearchFilter::class, properties: ['email.id' => 'exact'])]
#[ORM\Table(name: 'ntmb_email_attachment')]
#[ORM\Entity(repositoryClass: EmailAttachmentRepository::class)]
#[ORM\HasLifecycleCallbacks]
class EmailAttachment
{
    #[Groups(['email:view'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::STRING)]
    protected string $name;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $nameDirectory = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $extension = null;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected int $size = 0;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isVirus = false;

    #[Groups(['email:view'])]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $created;

    #[ORM\ManyToOne(targetEntity: 'Email', inversedBy: 'emailAttachments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected Email $email;

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $now = new DateTime();

        $this->created = $now;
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

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        $this->generateNameDirectory();

        return $this;
    }

    public function getNameDirectory(): ?string
    {
        return $this->nameDirectory;
    }

    public function setNameDirectory(?string $nameDirectory): self
    {
        $this->nameDirectory = $nameDirectory;

        return $this;
    }

    public function generateNameDirectory(): self
    {
        if (!$this->nameDirectory) {
            $this->nameDirectory = ByteString::fromRandom(10);
        }

        return $this;
    }

    public function getExtension($isPoint = false): ?string
    {
        if ($isPoint && $this->extension) {
            return '.' . $this->extension;
        }

        return $this->extension;
    }

    public function setExtension(?string $extension): self
    {
        $this->extension = strtolower($extension);

        return $this;
    }

//    public function getConvertBytes($val, $type_val, $type_wanted)
//    {
//        $tab_val = array("o", "ko", "Mo", "Go", "To", "Po", "Eo");
//        if (!(in_array($type_val, $tab_val) && in_array($type_wanted, $tab_val)))
//            return 0;
//        $tab = array_flip($tab_val);
//        $diff = $tab[$type_val] - $tab[$type_wanted];
//        if ($diff > 0)
//            return ($val * pow(1024, $diff));
//        if ($diff < 0)
//            return ($val / pow(1024, -$diff));
//        return ($val);
//    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function setSize(int $size): self
    {
        $this->size = $size;

        return $this;
    }

    public function getIsVirus(): bool
    {
        return $this->isVirus;
    }

    public function setIsVirus(bool $isVirus): self
    {
        $this->isVirus = $isVirus;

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

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function setEmail(Email $email): self
    {
        $this->email = $email;

        return $this;
    }

    #[Groups(['email:view'])]
    public function getDirPartiel(): string
    {
        return $this->getEmail()->getDirPartiel() . '/' . $this->getNameDirectory() . $this->getExtension(true);
    }
}
