<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\CampaignCategoryRepository;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Serializer\Annotation\Groups;
use Ramsey\Uuid\Doctrine\UuidGenerator;

#[ApiResource(shortName: 'ntemCampaignCategory')]
#[Get(security: "is_granted('CAMPAIGN_READ', object)")]
#[GetCollection(security: "is_granted('CAMPAIGN_READ', object)")]
#[Put(security: "is_granted('CAMPAIGN_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('CAMPAIGN_CREATE', object)")]
#[Delete(security: "is_granted('CAMPAIGN_DELETE', object)")]
#[ORM\Table(name: 'ntem_campaign_category')]
#[ORM\Entity(repositoryClass: CampaignCategoryRepository::class)] class CampaignCategory
{
    const TO_STRING_FIELD = 'name';

    #[Groups(['campaign:read'])]
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING)]
    protected ?string $name = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $description = null;

    #[Groups(['campaign:read'])]
    #[ORM\Column(type: Types::STRING, length: 20, nullable: true)]
    protected ?string $color = null;

    #[ORM\OneToMany(mappedBy: 'campaignCategory', targetEntity: 'Campaign')]
    protected Collection $campaigns;

    public function __construct()
    {
        $this->campaigns = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;

        return $this;
    }

    /**
     * @return Collection|Campaign[]
     */
    public function getCampaigns(): Collection|array
    {
        return $this->campaigns;
    }

    public function addCampaign(Campaign $campaign): self
    {
        if (!$this->campaigns->contains($campaign)) {
            $this->campaigns[] = $campaign;
            $campaign->setCampaignCategory($this);
        }

        return $this;
    }

    public function removeCampaign(Campaign $campaign): self
    {
        if ($this->campaigns->contains($campaign)) {
            $this->campaigns->removeElement($campaign);
            // set the owning side to null (unless already changed)
            if ($campaign->getCampaignCategory() === $this) {
                $campaign->setCampaignCategory(null);
            }
        }

        return $this;
    }
}
