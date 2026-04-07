<?php

namespace Nicotec\DedupeBundle\Model;

use DateTimeInterface;

abstract class Fusion
{
    protected string $id;
    protected Profile $profile;
    protected string $idModelKeep;
    protected DateTimeInterface $modelKeepUpdated;
    protected string $idModelDelete;
    protected DateTimeInterface $modelDeleteUpdated;
    protected bool $isFusionDelete = false;
    protected bool $isLock = false;
    protected string $lockCode = '';
    protected bool $isOk = false;
    protected bool $isNotOk = false;
    protected int $percent;
    protected DateTimeInterface $updated;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getProfile(): Profile
    {
        return $this->profile;
    }

    public function setProfile(Profile $profile = null): self
    {
        $this->profile = $profile;

        return $this;
    }

    public function getIdModelKeep(): string
    {
        return $this->idModelKeep;
    }

    public function setIdModelKeep(string $idModelKeep): self
    {
        $this->idModelKeep = $idModelKeep;

        return $this;
    }

    public function getModelKeepUpdated(): DateTimeInterface
    {
        return $this->modelKeepUpdated;
    }

    public function setModelKeepUpdated(DateTimeInterface $modelKeepUpdated)
    {
        $this->modelKeepUpdated = $modelKeepUpdated;
    }

    public function getIdModelDelete(): string
    {
        return $this->idModelDelete;
    }

    public function setIdModelDelete(string $idModelDelete): self
    {
        $this->idModelDelete = $idModelDelete;

        return $this;
    }

    public function getModelDeleteUpdated(): DateTimeInterface
    {
        return $this->modelDeleteUpdated;
    }

    public function setModelDeleteUpdated(DateTimeInterface $modelDeleteUpdated)
    {
        $this->modelDeleteUpdated = $modelDeleteUpdated;
    }

    public function getIsFusionDelete(): bool
    {
        return $this->isFusionDelete;
    }

    public function setIsFusionDelete(bool $isFusionDelete): self
    {
        $this->isFusionDelete = $isFusionDelete;

        return $this;
    }

    public function getIsLock(): bool
    {
        return $this->isLock;
    }

    public function setIsLock(bool $isLock): self
    {
        $this->isLock = $isLock;

        return $this;
    }

    public function getLockCode(): string
    {
        return $this->lockCode;
    }

    public function setLockCode(string $lockCode): self
    {
        $this->lockCode = $lockCode;

        return $this;
    }

    public function getIsOk(): bool
    {
        return $this->isOk;
    }

    public function setIsOk(bool $isOk): self
    {
        $this->isOk = $isOk;

        return $this;
    }

    public function getIsNotOk(): bool
    {
        return $this->isNotOk;
    }

    public function setIsNotOk(bool $isNotOk): self
    {
        $this->isNotOk = $isNotOk;

        return $this;
    }

    public function getPercent(): int
    {
        return $this->percent;
    }

    public function setPercent(int $percent): self
    {
        $this->percent = $percent;

        return $this;
    }

    public function getUpdated(): DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(DateTimeInterface $updated): self
    {
        $this->updated = $updated;

        return $this;
    }
}
