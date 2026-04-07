<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\SubscriptionRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemSubscription')]
#[ORM\Table(name: 'ntem_subscription')]
#[ORM\Entity(repositoryClass: SubscriptionRepository::class)]
class Subscription
{
    const TO_STRING_FIELD = 'name';

    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $name = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $tablesRestriction = null;

    #[ORM\OneToMany(mappedBy: 'subscription', targetEntity: 'SubscriptionLang')]
    protected Collection $subscriptionLangs;

    public function __construct()
    {
        $this->subscriptionLangs = new ArrayCollection();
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

    public function getTablesRestriction(): ?array
    {
        return $this->tablesRestriction;
    }

    public function setTablesRestriction(?array $tablesRestriction): self
    {
        $this->tablesRestriction = $tablesRestriction;

        return $this;
    }

    /**
     * @return Collection|SubscriptionLang[]
     */
    public function getSubscriptionLangs(): Collection|array
    {
        return $this->subscriptionLangs;
    }

    public function addSubscriptionLang(SubscriptionLang $subscriptionLang): self
    {
        if (!$this->subscriptionLangs->contains($subscriptionLang)) {
            $this->subscriptionLangs[] = $subscriptionLang;
            $subscriptionLang->setSubscription($this);
        }

        return $this;
    }

    public function removeSubscriptionLang(SubscriptionLang $subscriptionLang): self
    {
        if ($this->subscriptionLangs->contains($subscriptionLang)) {
            $this->subscriptionLangs->removeElement($subscriptionLang);
            // set the owning side to null (unless already changed)
            if ($subscriptionLang->getSubscription() === $this) {
                $subscriptionLang->setSubscription(null);
            }
        }

        return $this;
    }
}
