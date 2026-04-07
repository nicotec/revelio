<?php

namespace Nicotec\EmailingBundle\MessageHandler;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\SearchMemory;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Custom\CampaignCreate;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Message\RecipientAdd;
use Nicotec\EmailingBundle\Services\MessageBusEmailing;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(fromTransport: 'async')]
class CampaignCreateHandler
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageBusEmailing     $busEmailing,
    )
    {
    }

    public function __invoke(CampaignCreate $campaignCreate): CampaignCreate
    {
        $searchMemory = $this->em->getRepository(SearchMemory::class)->find($campaignCreate->searchMemory);

        if (!$searchMemory) {
            $campaignCreate->error = 'searchMemory 0';
        }

        $modelNewsletter = $this->em->getRepository(ModelNewsletter::class)->find($campaignCreate->modelNewsletter);

        if (!$modelNewsletter) {
            $campaignCreate->error = 'modelNewsletter 0';
        }

        $campaign = $this->em->getRepository(Campaign::class)->createModelToCampaign($modelNewsletter, $campaignCreate->dateSubmit);
        $campaignCreate->campaignId = $campaign->getId();

        $this->busEmailing->dispatch(new RecipientAdd(
            $campaignCreate->campaignId,
            $searchMemory->getClassName(),
            $searchMemory->getDql(),
            $searchMemory->getNbResult(),
        ));

        return $campaignCreate;
    }
}
