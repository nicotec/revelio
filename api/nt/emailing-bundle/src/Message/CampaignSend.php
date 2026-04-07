<?php

namespace Nicotec\EmailingBundle\Message;

final class CampaignSend
{
    public function __construct(
        private string $campaignId,
    )
    {
    }

    public function getCampaignId(): string
    {
        return $this->campaignId;
    }
}
