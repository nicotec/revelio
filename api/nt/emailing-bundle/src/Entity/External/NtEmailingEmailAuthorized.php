<?php

namespace Nicotec\EmailingBundle\Entity\External;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Doctrine\Filter\EmailValidFilter;

trait NtEmailingEmailAuthorized
{
    #[ApiFilter(EmailValidFilter::class)]
    #[ORM\Column(type: Types::BOOLEAN)]
    private bool $ntEmIsEmailUnauthorized = false;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\DateFilter::class)]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $ntEmDateEmailUnauthorized = null;

    public function isNtEmIsEmailUnauthorized(): bool
    {
        return $this->ntEmIsEmailUnauthorized;
    }

    public function setNtEmIsEmailUnauthorized(bool $ntEmIsEmailUnauthorized): self
    {
        if ($this->ntEmIsEmailUnauthorized === true && $ntEmIsEmailUnauthorized === false) {
            $this->ntEmDateEmailUnauthorized = null;
        }

        if ($this->ntEmIsEmailUnauthorized === false && $ntEmIsEmailUnauthorized === true) {
            $this->ntEmDateEmailUnauthorized = date_create();
        }

        $this->ntEmIsEmailUnauthorized = $ntEmIsEmailUnauthorized;

        return $this;
    }

    public function getNtEmDateEmailUnauthorized(): ?DateTimeInterface
    {
        return $this->ntEmDateEmailUnauthorized;
    }

    public function setNtEmDateEmailUnauthorized(?DateTimeInterface $ntEmDateEmailUnauthorized): self
    {
        $this->ntEmDateEmailUnauthorized = $ntEmDateEmailUnauthorized;

        return $this;
    }


}
