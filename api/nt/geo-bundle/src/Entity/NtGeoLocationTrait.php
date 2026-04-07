<?php

namespace Nicotec\GeoBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\GeoBundle\Doctrine\Filter\LocationFilter;
use Nicotec\GeoBundle\Model\Traits\GeoLocationFunctionTrait;

trait NtGeoLocationTrait
{
    use GeoLocationFunctionTrait;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 8, nullable: true)]
    #[ApiFilter(LocationFilter::class, properties: ['ntGeoLatitude'])]
    protected ?string $ntGeoLatitude = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 11, scale: 8, nullable: true)]
    protected ?string $ntGeoLongitude = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $ntGeoLocationAt = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $ntGeoIsPrecise = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $ntGeoIsDisable = false;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $ntGeoIsError = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $ntGeoInfo = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected ?string $ntGeoResume = null;
}
