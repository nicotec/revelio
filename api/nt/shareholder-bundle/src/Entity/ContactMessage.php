<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;

#[ApiResource(
    shortName: 'ntshContactMessage',
    paginationItemsPerPage: 25,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(PropertyFilter::class)]
#[ORM\Table(name: 'ntsh_contact_message')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class ContactMessage
{
    use MT\Uuid;
    use MT\CreatedUpdated;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $subject = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $question = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $responseOne = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $responseTwo = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $documentsList = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $comment = null;

    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    protected ?bool $isClose = null;

    /** @todo ajouter "Type de contact" (voir formulaire) */

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $dateEntry = null;

    #[ORM\ManyToOne(targetEntity: 'Shareholder')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Shareholder $shareholder = null;

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;
        return $this;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(?string $question): self
    {
        $this->question = $question;
        return $this;
    }

    public function getResponseOne(): ?string
    {
        return $this->responseOne;
    }

    public function setResponseOne(?string $responseOne): self
    {
        $this->responseOne = $responseOne;
        return $this;
    }

    public function getResponseTwo(): ?string
    {
        return $this->responseTwo;
    }

    public function setResponseTwo(?string $responseTwo): self
    {
        $this->responseTwo = $responseTwo;
        return $this;
    }

    public function getDocumentsList(): ?string
    {
        return $this->documentsList;
    }

    public function setDocumentsList(?string $documentsList): self
    {
        $this->documentsList = $documentsList;
        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): self
    {
        $this->comment = $comment;
        return $this;
    }

    public function getIsClose(): ?bool
    {
        return $this->isClose;
    }

    public function setIsClose(?bool $isClose): self
    {
        $this->isClose = $isClose;
        return $this;
    }

    public function getShareholder(): ?Shareholder
    {
        return $this->shareholder;
    }

    public function setShareholder(?Shareholder $shareholder): self
    {
        $this->shareholder = $shareholder;

        return $this;
    }

    public function getDateEntry(): ?DateTimeInterface
    {
        return $this->dateEntry;
    }

    public function setDateEntry(?DateTimeInterface $dateEntry): self
    {
        $this->dateEntry = $dateEntry;

        return $this;
    }
}
