<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;
use Nicotec\CrmBundle\Repository\ConfigRepository;

#[ApiResource(shortName: 'ntcrmConfig')]
#[ORM\Table(name: 'ntcrm_config')]
#[ORM\Entity(repositoryClass: ConfigRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Config
{
    use MT\Uuid;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $companyName;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $logo;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $emailAdmin;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $colorPrincipal;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $urlSite;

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
