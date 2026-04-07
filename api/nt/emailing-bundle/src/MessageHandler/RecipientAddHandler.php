<?php

namespace Nicotec\EmailingBundle\MessageHandler;

use Nicotec\EmailingBundle\Message\RecipientAdd;
use Nicotec\EmailingBundle\Services\RecipientAddManagement;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(fromTransport: 'async')]
final class RecipientAddHandler
{
    public function __construct(private RecipientAddManagement $recipientManagement)
    {
    }

    public function __invoke(RecipientAdd $message): void
    {
        $this->recipientManagement->addRecipientsDql(
            $message->getCampaignId(),
            $message->getClassName(),
            $message->getDql(),
            $message->getNbResult(),
        );
    }
}
