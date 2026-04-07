<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Nicotec\CrmBundle\Entity\Method as MT;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource(shortName: 'ntshActionVolumeDate')]
#[ORM\Table(name: 'ntsh_action_volume_date')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class ActionVolumeDate
{
    use MT\Uuid;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $title;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    protected DateTimeInterface $dateIntegration;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $filename = null;

    #[ORM\OneToMany(mappedBy: 'actionVolumeDate', targetEntity: 'ActionVolume')]
    protected Collection $actionVolumes;

    public function __construct()
    {
        $this->actionVolumes = new ArrayCollection();
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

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

    public function getDateIntegration(): ?DateTimeInterface
    {
        return $this->dateIntegration;
    }

    public function setDateIntegration(DateTimeInterface $dateIntegration): self
    {
        $this->dateIntegration = $dateIntegration;

        return $this;
    }

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(?string $filename): self
    {
        $this->filename = $filename;

        return $this;
    }

    /**
     * @return Collection|ActionVolume[]
     */
    public function getActionVolumes(): Collection|array
    {
        return $this->actionVolumes;
    }

    public function addActionVolume(ActionVolume $actionVolume): self
    {
        if (!$this->actionVolumes->contains($actionVolume)) {
            $this->actionVolumes[] = $actionVolume;
            $actionVolume->setActionVolumeDate($this);
        }

        return $this;
    }

    public function removeActionVolume(ActionVolume $actionVolume): self
    {
        if ($this->actionVolumes->contains($actionVolume)) {
            $this->actionVolumes->removeElement($actionVolume);
            // set the owning side to null (unless already changed)
            if ($actionVolume->getActionVolumeDate() === $this) {
                $actionVolume->setActionVolumeDate(null);
            }
        }

        return $this;
    }
}
