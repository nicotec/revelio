<?php

namespace Nicotec\EmailingBundle\Mercure;

final class CampaignExportTopic implements InterfaceEmailingTopic
{
    const TOPIC_URI = '/campaign/export/%s';

    private ?string $error;
    private bool $isStart = false;
    private bool $isFinish = false;
    private int $nbRecipientSend = 0;
    private int $nbRecipientTotal = 0;

    public function __construct(private string $campaignId)
    {
    }

    public function getTopic(): string
    {
        return sprintf(self::TOPIC_URI, $this->campaignId);
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    public function setError(?string $error): self
    {
        $this->error = $error;

        return $this;
    }

    public function getIsStart(): bool
    {
        return $this->isStart;
    }

    public function setIsStart(bool $isStart): self
    {
        $this->isStart = $isStart;

        return $this;
    }

    public function getIsFinish(): bool
    {
        return $this->isFinish;
    }

    public function setIsFinish(bool $isFinish): self
    {
        $this->isFinish = $isFinish;

        return $this;
    }

    public function getNbRecipientSend(): int
    {
        if ($this->nbRecipientSend > $this->nbRecipientTotal) {
            return $this->nbRecipientTotal;
        }

        return $this->nbRecipientSend;
    }

    public function setNbRecipientSend(int $nbRecipientSend): self
    {
        $this->nbRecipientSend = $nbRecipientSend;

        return $this;
    }

    public function getNbRecipientTotal(): int
    {
        return $this->nbRecipientTotal;
    }

    public function setNbRecipientTotal(int $nbRecipientTotal): self
    {
        $this->nbRecipientTotal = $nbRecipientTotal;

        return $this;
    }

    public function getPercentage(): int
    {
        $nb = ceil($this->nbRecipientSend * 100 / $this->nbRecipientTotal);

        if ($nb > 100 || $this->getIsFinish() === true) {
            return 100;
        }

        return $nb;
    }
}
