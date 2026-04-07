<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ImageRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemImage')]
#[Get(security: "is_granted('CAMPAIGN_READ', object)")]
#[GetCollection(security: "is_granted('CAMPAIGN_READ', object)")]
#[Put(security: "is_granted('CAMPAIGN_EDIT', object)")]
#[Post(securityPostDenormalize: "is_granted('CAMPAIGN_CREATE', object)")]
#[Delete(security: "is_granted('CAMPAIGN_DELETE', object)")]
#[ORM\Table(name: 'ntem_image')]
#[ORM\Entity(repositoryClass: ImageRepository::class)]
class Image
{
    const DIR = 'images';

    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $idOld = null;

    #[ORM\Column(type: Types::TEXT)]
    protected string $urlOrigin;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $url = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isHttpError = false;

    #[ORM\Column(type: Types::INTEGER)]
    protected int $num;

    #[ORM\ManyToOne(targetEntity: 'CampaignLang', inversedBy: 'images')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    protected CampaignLang $campaignLang;

    public function __clone()
    {
        $this->id = null;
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

    public function getUrlOrigin(): ?string
    {
        return $this->urlOrigin;
    }

    public function setUrlOrigin(?string $urlOrigin): self
    {
        $this->urlOrigin = $urlOrigin;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getIsHttpError(): bool
    {
        return $this->isHttpError;
    }

    public function setIsHttpError(bool $isHttpError): self
    {
        $this->isHttpError = $isHttpError;

        return $this;
    }

    public function getNum(): ?int
    {
        return $this->num;
    }

    public function setNum(?int $num): self
    {
        $this->num = $num;

        return $this;
    }

    public function getCampaignLang(): ?CampaignLang
    {
        return $this->campaignLang;
    }

    public function setCampaignLang(?CampaignLang $campaignLang): self
    {
        $this->campaignLang = $campaignLang;

        return $this;
    }
}
