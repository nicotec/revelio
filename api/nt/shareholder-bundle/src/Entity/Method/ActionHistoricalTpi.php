<?php

namespace Nicotec\ShareholderBundle\Entity\Method;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait ActionHistoricalTpi
{
    #Nombre d'actions au porteur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbBearerShares0 = 0;

    #Nombre d'actions au nominatif
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbRegisteredShares0 = 0;

    #Nombre d'actions total
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbTotalShares0 = 0;

    //-----------------------------------------------------------

    #Nombre d'actions au porteur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbBearerShares1 = 0;

    #Nombre d'actions au nominatif
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbRegisteredShares1 = 0;

    #Nombre d'actions total
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbTotalShares1 = 0;

    //-----------------------------------------------------------

    #Nombre d'actions au porteur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbBearerShares2 = 0;

    #Nombre d'actions au nominatif
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbRegisteredShares2 = 0;

    #Nombre d'actions total
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbTotalShares2 = 0;

    //-----------------------------------------------------------

    #Nombre d'actions au porteur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbBearerShares3 = 0;

    #Nombre d'actions au nominatif
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbRegisteredShares3 = 0;

    #Nombre d'actions total
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbTotalShares3 = 0;

    //-----------------------------------------------------------

    #Nombre d'actions au porteur
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbBearerShares4 = 0;

    #Nombre d'actions au nominatif
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbRegisteredShares4 = 0;

    #Nombre d'actions total
    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\NumericFilter::class)]
    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $nbTotalShares4 = 0;

    public function getNbBearerShares0(): ?int
    {
        return $this->nbBearerShares0;
    }

    public function setNbBearerShares0(?int $nbBearerShares0): self
    {
        $this->nbBearerShares0 = $nbBearerShares0;
        $this->setNbTotalShares0();

        return $this;
    }

    public function getNbRegisteredShares0(): ?int
    {
        return $this->nbRegisteredShares0;
    }

    public function setNbRegisteredShares0(?int $nbRegisteredShares0): self
    {
        $this->nbRegisteredShares0 = $nbRegisteredShares0;
        $this->setNbTotalShares0();

        return $this;
    }

    public function getNbTotalShares0(): ?int
    {
        return $this->nbTotalShares0;
    }

    public function setNbTotalShares0(): self
    {
        $this->nbTotalShares0 = $this->nbBearerShares0 + $this->nbRegisteredShares0;

        return $this;
    }

    public function getNbBearerShares1(): ?int
    {
        return $this->nbBearerShares1;
    }

    public function setNbBearerShares1(?int $nbBearerShares1): self
    {
        $this->nbBearerShares1 = $nbBearerShares1;
        $this->setNbTotalShares1();

        return $this;
    }

    public function getNbRegisteredShares1(): ?int
    {
        return $this->nbRegisteredShares1;
    }

    public function setNbRegisteredShares1(?int $nbRegisteredShares1): self
    {
        $this->nbRegisteredShares1 = $nbRegisteredShares1;
        $this->setNbTotalShares1();

        return $this;
    }

    public function getNbTotalShares1(): ?int
    {
        return $this->nbTotalShares1;
    }

    public function setNbTotalShares1(): self
    {
        $this->nbTotalShares1 = $this->nbBearerShares1 + $this->nbRegisteredShares1;

        return $this;
    }

    public function getNbBearerShares2(): ?int
    {
        return $this->nbBearerShares2;
    }

    public function setNbBearerShares2(?int $nbBearerShares2): self
    {
        $this->nbBearerShares2 = $nbBearerShares2;
        $this->setNbTotalShares2();

        return $this;
    }

    public function getNbRegisteredShares2(): ?int
    {
        return $this->nbRegisteredShares2;
    }

    public function setNbRegisteredShares2(?int $nbRegisteredShares2): self
    {
        $this->nbRegisteredShares2 = $nbRegisteredShares2;
        $this->setNbTotalShares2();

        return $this;
    }

    public function getNbTotalShares2(): ?int
    {
        return $this->nbTotalShares2;
    }

    public function setNbTotalShares2(): self
    {
        $this->nbTotalShares2 = $this->nbBearerShares2 + $this->nbRegisteredShares2;

        return $this;
    }

    public function getNbBearerShares3(): ?int
    {
        return $this->nbBearerShares3;
    }

    public function setNbBearerShares3(?int $nbBearerShares3): self
    {
        $this->nbBearerShares3 = $nbBearerShares3;
        $this->setNbTotalShares3();

        return $this;
    }

    public function getNbRegisteredShares3(): ?int
    {
        return $this->nbRegisteredShares3;
    }

    public function setNbRegisteredShares3(?int $nbRegisteredShares3): self
    {
        $this->nbRegisteredShares3 = $nbRegisteredShares3;
        $this->setNbTotalShares3();

        return $this;
    }

    public function getNbTotalShares3(): ?int
    {
        return $this->nbTotalShares3;
    }

    public function setNbTotalShares3(): self
    {
        $this->nbTotalShares0 = $this->nbBearerShares3 + $this->nbRegisteredShares3;

        return $this;
    }

    public function getNbBearerShares4(): ?int
    {
        return $this->nbBearerShares4;
    }

    public function setNbBearerShares4(?int $nbBearerShares4): self
    {
        $this->nbBearerShares4 = $nbBearerShares4;
        $this->setNbTotalShares4();

        return $this;
    }

    public function getNbRegisteredShares4(): ?int
    {
        return $this->nbRegisteredShares4;
    }

    public function setNbRegisteredShares4(?int $nbRegisteredShares4): self
    {
        $this->nbRegisteredShares4 = $nbRegisteredShares4;
        $this->setNbTotalShares4();

        return $this;
    }

    public function getNbTotalShares4(): ?int
    {
        return $this->nbTotalShares4;
    }

    public function setNbTotalShares4(): self
    {
        $this->nbTotalShares4 = $this->nbBearerShares4 + $this->nbRegisteredShares4;

        return $this;
    }


}
