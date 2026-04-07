<?php

namespace Nicotec\CrmBundle\Util\User;

use DateTimeInterface;

interface UserCrmInterface
{
    public function getPassword(): ?string;

    public function setPassword(string $password): self;

    public function getEmail(): ?string;

    public function getPhone(): ?string;

    public function getIsEnabled(): bool;

    public function getSlugForgetPassword(): ?string;

    public function setSlugForgetPassword(?string $slugForgetPassword);

    public function getDateForgetPassword(): ?DateTimeInterface;

    public function setDateForgetPassword(?DateTimeInterface $dateForgetPasswordValid): void;

    public function isDoubleAuthentication(): bool;

    public function setIsDoubleAuthentication(bool $isDoubleAuthentication): self;

    public function getMethodDoubleAuthentication(): ?string;

    public function setMethodDoubleAuthentication(?string $methodDoubleAuthentication): self;

    public function getSlugDoubleAuthentication(): ?string;

    public function setSlugDoubleAuthentication(?string $slugDoubleAuthentication): self;

    public function getDateDoubleAuthentication(): ?DateTimeInterface;

    public function setDateDoubleAuthentication(?DateTimeInterface $dateDoubleAuthentication): self;
}
