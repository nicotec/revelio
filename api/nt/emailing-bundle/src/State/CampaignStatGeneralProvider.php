<?php

namespace Nicotec\EmailingBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\State\CampaignStatGeneral;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Nicotec\EmailingBundle\Repository\RecipientRepository;
use Nicotec\EmailingBundle\Repository\StatisticRepository;
use Nicotec\EmailingBundle\Repository\SubscriptionRepository;

class CampaignStatGeneralProvider implements ProviderInterface
{
    public function __construct(private CampaignRepository     $campaignRepository,
                                private StatisticRepository    $statisticRepository,
                                private EntityManagerInterface $em,
                                private SubscriptionRepository $subscriptionRepository,
                                private RecipientRepository    $recipientRepository)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): CampaignStatGeneral
    {
        $cs = new CampaignStatGeneral();

        $statistic = $this->statisticRepository->getOneSlug('general');

        if (!$statistic->getResults()) {
            $statistic->setResults([
//                'lastCampaign' => $this->campaignRepository->getLastCampaign(),
                'nbEmailTotalSend' => $this->recipientRepository->getStat_NbEmailTotalSend(),
                'nbSubscriptions' => $this->subscriptionRepository->countSum()['total'],
                'nbCampaignsSend' => $this->campaignRepository->getStat_NbCampaignsSend(),
                'nbCampaignsNotSend' => $this->campaignRepository->getStat_NbCampaignsNotSend(),
            ]);
            $this->em->flush();
        }

        $results = $statistic->getResults();

//        $cs->lastCampaign = $results['lastCampaign'];
        $cs->nbEmailTotalSend = $results['nbEmailTotalSend'];
        $cs->nbSubscriptions = $results['nbSubscriptions'];
        $cs->nbCampaignsSend = $results['nbCampaignsSend'];
        $cs->nbCampaignsNotSend = $results['nbCampaignsNotSend'];

        return $cs;
    }
}
