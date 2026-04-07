<?php

namespace Nicotec\DriveBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntdrConfig')]
#[ORM\Table(name: 'ntdr_config')]
#[ORM\Entity]
class Config
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $companyName = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $logo = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $emailAdmin = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $colorPrincipal = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $urlSite = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }

    public function setCompanyName(?string $companyName): self
    {
        $this->companyName = $companyName;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }

    public function getEmailAdmin(): ?string
    {
        return $this->emailAdmin;
    }

    public function setEmailAdmin(?string $emailAdmin): self
    {
        $this->emailAdmin = $emailAdmin;

        return $this;
    }

    public function getColorPrincipal(): ?string
    {
        return $this->colorPrincipal;
    }

    public function setColorPrincipal(?string $colorPrincipal): self
    {
        $this->colorPrincipal = $colorPrincipal;

        return $this;
    }

    public function getUrlSite(): ?string
    {
        return $this->urlSite;
    }

    public function setUrlSite(?string $urlSite): self
    {
        $this->urlSite = $urlSite;

        return $this;
    }
}
