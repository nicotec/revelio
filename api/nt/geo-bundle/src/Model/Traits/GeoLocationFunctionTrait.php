<?php

namespace Nicotec\GeoBundle\Model\Traits;

use DateTimeInterface;

trait GeoLocationFunctionTrait
{
    public function getNtGeoLatitude(): ?string
    {
        return $this->ntGeoLatitude;
    }

    public function setNtGeoLatitude(?string $ntGeoLatitude): self
    {
        $this->ntGeoLatitude = $ntGeoLatitude;

        return $this;
    }

    public function getNtGeoLongitude(): ?string
    {
        return $this->ntGeoLongitude;
    }

    public function setNtGeoLongitude(?string $ntGeoLongitude): self
    {
        $this->ntGeoLongitude = $ntGeoLongitude;

        return $this;
    }

    public function getNtGeoLocationAt(): ?DateTimeInterface
    {
        return $this->ntGeoLocationAt;
    }

    public function setNtGeoLocationAt(?DateTimeInterface $ntGeoLocationAt): self
    {
        $this->ntGeoLocationAt = $ntGeoLocationAt;

        return $this;
    }

    public function getNtGeoIsPrecise(): bool
    {
        return $this->ntGeoIsPrecise;
    }

    public function setNtGeoIsPrecise(bool $ntGeoIsPrecise): self
    {
        $this->ntGeoIsPrecise = $ntGeoIsPrecise;

        return $this;
    }

    public function getNtGeoIsDisable(): bool
    {
        return $this->ntGeoIsDisable;
    }

    public function setNtGeoIsDisable(bool $ntGeoIsDisable): self
    {
        $this->ntGeoIsDisable = $ntGeoIsDisable;

        return $this;
    }

    public function getNtGeoIsError(): bool
    {
        return $this->ntGeoIsError;
    }

    public function setNtGeoIsError(bool $ntGeoIsError): self
    {
        $this->ntGeoIsError = $ntGeoIsError;

        return $this;
    }

    public function getNtGeoInfo(): ?string
    {
        return $this->ntGeoInfo;
    }

    public function setNtGeoInfo(?string $ntGeoInfo): self
    {
        $this->ntGeoInfo = $ntGeoInfo;

        return $this;
    }

    public function getNtGeoResume(): ?string
    {
        return $this->ntGeoResume;
    }

    public function setNtGeoResume(?string $ntGeoResume): self
    {
        $this->ntGeoResume = $ntGeoResume;

        return $this;
    }
}
