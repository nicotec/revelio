<?php

namespace Nicotec\EmailingBundle\Message;

final class CampaignExport
{
    private ?string $error = null;

    public function __construct(
        private string  $campaignId,
        private int     $nbResult,
        private ?string $topic = null,
    )
    {
    }

    public function getCampaignId(): string
    {
        return $this->campaignId;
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

    public function getTopic(): ?string
    {
        return $this->topic;
    }

    public function setTopic(?string $topic): self
    {
        $this->topic = $topic;

        return $this;
    }
}
