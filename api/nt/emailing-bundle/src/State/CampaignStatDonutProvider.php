<?php

namespace Nicotec\EmailingBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\State\CampaignStatDonut;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Nicotec\EmailingBundle\Repository\StatisticRepository;

class CampaignStatDonutProvider implements ProviderInterface
{
    public function __construct(private CampaignRepository     $campaignRepository,
                                private StatisticRepository    $statisticRepository,
                                private EntityManagerInterface $em,
    )
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): CampaignStatDonut|null
    {
        $campaign = $this->campaignRepository->find($uriVariables['id']);

        if (!$campaign) {
            return null;
        }

        $cs = new CampaignStatDonut();
        $cs->id = $uriVariables['id'];

        $statistic = $this->statisticRepository->getOneSlug('donut', $campaign);
        if (!$statistic->getResults()) {
            $statResults = $this->campaignRepository->getStat_Donut($campaign)->toArray();
            $statistic->setResults($statResults);
            $this->em->flush();

            $cs->results = $statResults;
        } else {
            $cs->results = $statistic->getResults();
        }

        return $cs;
    }
}
