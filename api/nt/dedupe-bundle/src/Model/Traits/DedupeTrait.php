<?php

namespace Nicotec\DedupeBundle\Model\Traits;

trait DedupeTrait
{
    protected ?bool $dedupeIsDisable = false;

    protected ?string $dedupeCode;

    public function getDedupeIsDisable(): ?bool
    {
        return $this->dedupeIsDisable;
    }

    public function setDedupeIsDisable(?bool $dedupeIsDisable)
    {
        $this->dedupeIsDisable = $dedupeIsDisable;
    }

    public function getDedupeCode(): ?string
    {
        return $this->dedupeCode;
    }

    public function setDedupeCode(?string $dedupeCode)
    {
        $this->dedupeCode = $dedupeCode;
    }
}
