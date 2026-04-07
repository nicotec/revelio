<?php

namespace Nicotec\EmailingBundle\Message;

final class RecipientAdd
{
    private ?string $error = null;

    public function __construct(
        private string $campaignId,
        private string $className,
        private string $dql,
        private int    $nbResult,
    )
    {
    }

    public function getCampaignId(): string
    {
        return $this->campaignId;
    }

    public function getClassName(): string
    {
        return $this->className;
    }

    public function getDql(): string
    {
        return $this->dql;
    }

    public function getNbResult(): int
    {
        return $this->nbResult;
    }

    public function setError(string $error): self
    {
        $this->error = $error;

        return $this;
    }

    public function getError(): string
    {
        return $this->error;
    }
}
