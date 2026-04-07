<?php

namespace Nicotec\ShareholderBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\ShareholderBundle\Entity\Shareholder;

trait ActionShareholder
{
    #Nombre d'actions au porteur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbBearerShares = 0;

    #Nombre d'actions au nominatif administré
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbAdministeredRegisteredShares = 0;

    #Nombre d'actions au nominatif pur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbPureRegisteredShares = 0;

    #Nombre d'actions total
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbTotalShares = 0;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    protected ?int $nbTotalFamilyShares = 0;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $slugFamily = null;

    #[ORM\ManyToOne(targetEntity: 'Shareholder')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?Shareholder $family = null;

    public function getNbBearerShares(): ?int
    {
        return $this->nbBearerShares;
    }

    public function setNbBearerShares(?int $nbBearerShares): self
    {
        $this->nbBearerShares = $nbBearerShares;
        $this->setNbTotalShares();

        return $this;
    }

    public function getNbAdministeredRegisteredShares(): ?int
    {
        return $this->nbAdministeredRegisteredShares;
    }

    public function setNbAdministeredRegisteredShares(?int $nbAdministeredRegisteredShares): self
    {
        $this->nbAdministeredRegisteredShares = $nbAdministeredRegisteredShares;
        $this->setNbTotalShares();

        return $this;
    }

    public function getNbPureRegisteredShares(): ?int
    {
        return $this->nbPureRegisteredShares;
    }

    public function setNbPureRegisteredShares(?int $nbPureRegisteredShares): self
    {
        $this->nbPureRegisteredShares = $nbPureRegisteredShares;
        $this->setNbTotalShares();

        return $this;
    }

    public function getNbTotalShares(): ?int
    {
        return $this->nbBearerShares + $this->nbAdministeredRegisteredShares + $this->nbPureRegisteredShares;
    }

    public function setNbTotalShares(): self
    {
        $this->nbTotalShares = $this->nbBearerShares + $this->nbAdministeredRegisteredShares + $this->nbPureRegisteredShares;

        return $this;
    }

    public function getNbTotalFamilyShares(): ?int
    {
        return $this->nbTotalFamilyShares;
    }

    public function setNbTotalFamilyShares(?int $nbTotalFamilyShares): self
    {
        $this->nbTotalFamilyShares = $nbTotalFamilyShares;

        return $this;
    }

    public function getSlugFamily(): ?string
    {
        return $this->slugFamily;
    }

    public function setSlugFamily(?string $slugFamily): self
    {
        $this->slugFamily = $slugFamily;

        return $this;
    }

    public function getFamily(): ?self
    {
        return $this->family;
    }

    public function setFamily(?self $family): self
    {
        $this->family = $family;

        return $this;
    }
}
