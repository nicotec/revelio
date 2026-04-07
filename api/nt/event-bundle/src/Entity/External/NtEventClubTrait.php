<?php

namespace Nicotec\EventBundle\Entity\External;

use Doctrine\ORM\Mapping as ORM;
use Nicotec\EventBundle\Entity\UserClub;

trait NtEventClubTrait
{
    #[ORM\ManyToOne(targetEntity: UserClub::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?UserClub $ntEventUserClub = null;

    abstract public function getEmail(): ?string;

    abstract public function getLanguage(): ?string;

    abstract public function getFirstname(): ?string;

    abstract public function getLastname(): ?string;

    public function getNtEventUserClub(): ?UserClub
    {
        return $this->ntEventUserClub;
    }

    public function setNtEventUserClub(?UserClub $ntEventUserClub): self
    {
        $this->ntEventUserClub = $ntEventUserClub;

        return $this;
    }

//    use NtEventInscriptionMTM;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isNtEventClub = false;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isNtEventActive = false;
//
//    /**
//     * @ORM\Column(type="integer", length=45, nullable=true)
//     */
//    protected $ntEventNumber;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isNtEventNotProof = false;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isNtEventCardToDo = false;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isNtEventVip = false;
//
//    /**
//     * @ORM\Column(type="datetime", nullable=true)
//     */
//    protected $ntEventDateInscription;
//
//    /**
//     * @ORM\Column(type="string", length=255, nullable=true)
//     */
//    protected $ntEventPassword;
//
//    /**
//     * @ORM\Column(type="string", length=400, nullable=true)
//     */
//    protected $ntEventPasswordReminderCode;
//
//    /**
//     * @ORM\Column(type="datetime", nullable=true)
//     */
//    protected $ntEventPasswordReminderExpire;
//
//    /**
//     * @ORM\Column(type="boolean")
//     */
//    protected $isNtEventUnsubscribe = false;
//
//    /**
//     * @ORM\Column(type="datetime", nullable=true)
//     */
//    protected $ntEventDateUnsubscribe;
//
//
//    public function getIsNtEventClub(): ?bool
//    {
//        return $this->isNtEventClub;
//    }
//
//    public function setIsNtEventClub(?bool $isNtEventClub): self
//    {
//        $this->isNtEventClub = $isNtEventClub;
//
//        return $this;
//    }
//
//    public function getIsNtEventActive(): ?bool
//    {
//        return $this->isNtEventActive;
//    }
//
//    public function setIsNtEventActive(?bool $isNtEventActive): self
//    {
//        $this->isNtEventActive = $isNtEventActive;
//
//        return $this;
//    }
//
//    public function getNtEventNumber(): ?int
//    {
//        return $this->ntEventNumber;
//    }
//
//    public function setNtEventNumber(?int $ntEventNumber = null): self
//    {
//        $this->ntEventNumber = ($ntEventNumber) ?? ($this->ntEventNumber ?? random_int(10000000, 99999999));
//
//        return $this;
//    }
//
//    public function getIsNtEventNotProof(): ?bool
//    {
//        return $this->isNtEventNotProof;
//    }
//
//    public function setIsNtEventNotProof(?bool $isNtEventNotProof): self
//    {
//        $this->isNtEventNotProof = $isNtEventNotProof;
//
//        return $this;
//    }
//
//    public function getIsNtEventCardToDo(): ?bool
//    {
//        return $this->isNtEventCardToDo;
//    }
//
//    public function setIsNtEventCardToDo(?bool $isNtEventCardToDo): self
//    {
//        $this->isNtEventCardToDo = $isNtEventCardToDo;
//
//        return $this;
//    }
//
//    public function getIsNtEventVip(): ?bool
//    {
//        return $this->isNtEventVip;
//    }
//
//    public function setIsNtEventVip(?bool $isNtEventVip): self
//    {
//        $this->isNtEventVip = $isNtEventVip;
//
//        return $this;
//    }
//
//    public function getNtEventDateInscription(): ?\DateTimeInterface
//    {
//        return $this->ntEventDateInscription;
//    }
//
//    public function setNtEventDateInscription(?\DateTimeInterface $ntEventDateInscription): self
//    {
//        $this->ntEventDateInscription = $ntEventDateInscription;
//
//        return $this;
//    }
//
//    public function getNtEventPassword(): ?string
//    {
//        return $this->ntEventPassword;
//    }
//
//    public function setNtEventPassword(?string $ntEventPassword): self
//    {
//        $this->ntEventPassword = $ntEventPassword;
//
//        return $this;
//    }
//
//    public function getNtEventPasswordReminderCode(): ?string
//    {
//        return $this->ntEventPasswordReminderCode;
//    }
//
//    public function setNtEventPasswordReminderCode(?string $ntEventPasswordReminderCode): self
//    {
//        $this->ntEventPasswordReminderCode = $ntEventPasswordReminderCode;
//
//        return $this;
//    }
//
//    public function getNtEventPasswordReminderExpire(): ?\DateTimeInterface
//    {
//        return $this->ntEventPasswordReminderExpire;
//    }
//
//    public function setNtEventPasswordReminderExpire(?\DateTimeInterface $ntEventPasswordReminderExpire): self
//    {
//        $this->ntEventPasswordReminderExpire = $ntEventPasswordReminderExpire;
//
//        return $this;
//    }
//
//    public function getIsNtEventUnsubscribe(): ?bool
//    {
//        return $this->isNtEventUnsubscribe;
//    }
//
//    public function setIsNtEventUnsubscribe(?bool $isNtEventUnsubscribe): self
//    {
//        $this->isNtEventUnsubscribe = $isNtEventUnsubscribe;
//
//        return $this;
//    }
//
//    public function getNtEventDateUnsubscribe(): ?\DateTimeInterface
//    {
//        return $this->ntEventDateUnsubscribe;
//    }
//
//    public function setNtEventDateUnsubscribe(?\DateTimeInterface $ntEventDateUnsubscribe): self
//    {
//        $this->ntEventDateUnsubscribe = $ntEventDateUnsubscribe;
//
//        return $this;
//    }
//
//    //@todo à déplacer
//    //---------------------------------CALCUL------------------------------------
//
//    public function ntEventclubPasswordChange(string $addIntervalSpec = 'PT48H', int $length = 12)
//    {
//        $dt = new \DateTime();
//        $di = new \DateInterval($addIntervalSpec);
//        $dt->add($di);
//
//        $this->ntEventPasswordReminderCode = bin2hex(random_bytes($length));
//        $this->ntEventPasswordReminderExpire = $dt;
//
//        return $this->ntEventPasswordReminderCode;
//    }
//
//    public function isNtEventClubPasswordValid($code = false)
//    {
//        if ($this->ntEventPasswordReminderExpire instanceof \DateTime
//            && $this->ntEventPasswordReminderExpire->format('YmdH') > date('YmdH')
//            && $code === $this->ntEventPasswordReminderCode
//        ) {
//            return true;
//        }
//
//        return false;
//    }
}
