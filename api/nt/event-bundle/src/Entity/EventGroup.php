<?php

namespace Nicotec\EventBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Nicotec\EventBundle\Repository\EventGroupRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;

#[ApiResource(shortName: 'nteventEventGroup')]
#[ORM\Table(name: 'ntevent_event_group')]
#[ORM\Entity(repositoryClass: EventGroupRepository::class)]
class EventGroup
{
    #[Groups(['event:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['event:read'])]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $nbInscEventMax = 0;

    #[ORM\OneToMany(mappedBy: 'eventGroup', targetEntity: Event::class)]
    protected Collection $events;

    public function __construct()
    {
        $this->events = new ArrayCollection();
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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getNbInscEventMax(): int
    {
        return $this->nbInscEventMax;
    }

    public function setNbInscEventMax(int $nbInscEventMax): self
    {
        $this->nbInscEventMax = $nbInscEventMax;

        return $this;
    }

    /**
     * @return Collection|Event[]
     */
    public function getEvents(): Collection|array
    {
        return $this->events;
    }

    public function addEvent(Event $event): self
    {
        if (!$this->events->contains($event)) {
            $this->events[] = $event;
            $event->setEventGroup($this);
        }

        return $this;
    }

    public function removeEvent(Event $event): self
    {
        if ($this->events->contains($event)) {
            $this->events->removeElement($event);
            // set the owning side to null (unless already changed)
            if ($event->getEventGroup() === $this) {
                $event->setEventGroup(null);
            }
        }

        return $this;
    }
}
