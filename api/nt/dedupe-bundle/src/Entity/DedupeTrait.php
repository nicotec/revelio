<?php

namespace Nicotec\DedupeBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait DedupeTrait
{
    #[ORM\Column(type: Types::BOOLEAN, nullable: true)]
    private ?bool $dedupeIsDisable = false;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $dedupeCode;

    public function getDedupeIsDisable(): ?bool
    {
        return $this->dedupeIsDisable;
    }

    public function setDedupeIsDisable(?bool $dedupeIsDisable): self
    {
        $this->dedupeIsDisable = $dedupeIsDisable;

        return $this;
    }

    public function getDedupeCode(): ?string
    {
        return $this->dedupeCode;
    }

    public function setDedupeCode(?string $dedupeCode): self
    {
        $this->dedupeCode = $dedupeCode;

        return $this;
    }
}
