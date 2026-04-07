<?php

namespace Nicotec\EmailingBundle\MessageHandler;

use Nicotec\EmailingBundle\Message\CampaignSend;
use Nicotec\EmailingBundle\Services\SendTask;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(fromTransport: 'async')]
final class CampaignSendHandler
{
    public function __construct(private SendTask $sendTask)
    {
    }

    public function __invoke(CampaignSend $message): void
    {
        $this->sendTask->sendCampaign($message->getCampaignId());
    }
}
