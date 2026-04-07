<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Nicotec\CrmBundle\Entity\Method as MT;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource(shortName: 'ntshActionVolume')]
#[ORM\Table(name: 'ntsh_action_volume')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class ActionVolume
{
    use MT\Uuid;

    #[ORM\Column(type: Types::STRING)]
    protected string $slug;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected int $nbActionAdm = 0;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbActionPur = 0;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbActionPorteur = 0;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbActionTotal = 0;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbActionFoyer = 0;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbActionOther = 0;

    #[ORM\ManyToOne(targetEntity: 'ActionVolumeDate', inversedBy: 'actionVolumes')]
    #[ORM\JoinColumn(nullable: false)]
    protected ActionVolumeDate $actionVolumeDate;

    #[ORM\ManyToOne(targetEntity: 'Tpi', inversedBy: 'actionVolumes')]
    #[ORM\JoinColumn(nullable: false)]
    protected Tpi $tpi;

    public function getSlug(): int
    {
        return $this->slug;
    }

    public function setSlug(int $slug): void
    {
        $this->slug = $slug;
    }

    public function getNbActionAdm(): ?int
    {
        return $this->nbActionAdm;
    }

    public function setNbActionAdm(?int $nbActionAdm): self
    {
        $this->nbActionAdm = $nbActionAdm;

        return $this;
    }

    public function getNbActionPur(): ?int
    {
        return $this->nbActionPur;
    }

    public function setNbActionPur(?int $nbActionPur): self
    {
        $this->nbActionPur = $nbActionPur;

        return $this;
    }

    public function getNbActionPorteur(): ?int
    {
        return $this->nbActionPorteur;
    }

    public function setNbActionPorteur(?int $nbActionPorteur): self
    {
        $this->nbActionPorteur = $nbActionPorteur;

        return $this;
    }

    public function getNbActionTotal(): ?int
    {
        return $this->nbActionAdm + $this->nbActionPorteur + $this->nbActionPur + $this->nbActionOther;
    }

    public function getNbActionFoyer(): ?int
    {
        return $this->nbActionFoyer;
    }

    public function setNbActionFoyer(?int $nbActionFoyer): self
    {
        $this->nbActionFoyer = $nbActionFoyer;

        return $this;
    }

    public function getNbActionOther(): ?int
    {
        return $this->nbActionOther;
    }

    public function setNbActionOther(?int $nbActionOther): self
    {
        $this->nbActionOther = $nbActionOther;

        return $this;
    }

    public function getActionVolumeDate(): ?ActionVolumeDate
    {
        return $this->actionVolumeDate;
    }

    public function setActionVolumeDate(?ActionVolumeDate $actionVolumeDate): self
    {
        $this->actionVolumeDate = $actionVolumeDate;

        return $this;
    }

    public function getTpi(): ?Tpi
    {
        return $this->tpi;
    }

    public function setTpi(?Tpi $tpi): self
    {
        $this->tpi = $tpi;

        return $this;
    }
}
