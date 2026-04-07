<?php

namespace Nicotec\EmailingBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\State\CampaignStatLink;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Nicotec\EmailingBundle\Repository\LinkCampaignLangRepository;
use Nicotec\EmailingBundle\Repository\StatisticRepository;

class CampaignStatLinkProvider implements ProviderInterface
{
    public function __construct(private CampaignRepository         $campaignRepository,
                                private LinkCampaignLangRepository $linkCampaignLangRepository,
                                private StatisticRepository        $statisticRepository,
                                private EntityManagerInterface     $em,
    )
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): CampaignStatLink|null
    {
        $campaign = $this->campaignRepository->find($uriVariables['id']);

        if (!$campaign) {
            return null;
        }

        $cs = new CampaignStatLink();
        $cs->id = $uriVariables['id'];

        $statistic = $this->statisticRepository->getOneSlug('link', $campaign);

        if (!$statistic->getResults()) {
            $results = [];
            foreach ($campaign->getCampaignLangs() as $a => $campaignLang) {
                $results[$a] = [
                    'campaignLang' => $campaignLang->getId(),
                    'stats' => $this->linkCampaignLangRepository->statClicks($campaignLang)
                ];
            }
            $statistic->setResults($results);
            $this->em->flush();

            $cs->results = $results;
        } else {
            $cs->results = $statistic->getResults();
        }

        return $cs;
    }
}
