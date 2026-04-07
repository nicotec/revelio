<?php

namespace Nicotec\EmailingBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\State\CampaignStatMonthOverAYear;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Nicotec\EmailingBundle\Repository\StatisticRepository;

class CampaignStatMonthOverAYearProvider implements ProviderInterface
{
    public function __construct(private CampaignRepository     $campaignRepository,
                                private StatisticRepository    $statisticRepository,
                                private EntityManagerInterface $em,
    )
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): CampaignStatMonthOverAYear
    {
        $cs = new CampaignStatMonthOverAYear();

        $statistic = $this->statisticRepository->getOneSlug('monthOverAYear');

        if (!$statistic->getResults()) {
            $statResults = $this->campaignRepository->getStat_MonthOverAYears()->toArray();
            $statistic->setResults($statResults);
            $this->em->flush();
        } else {
            $statResults = $statistic->getResults();
        }

        $cs->unit = $statResults['unit'];
        $cs->dates = $statResults['dates'];
        $cs->data = $statResults['data'];

        return $cs;
    }
}
