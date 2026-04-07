<?php

namespace Nicotec\EmailingBundle\Controller;

use DateInterval;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Nicotec\EmailingBundle\Repository\LinkCampaignLangRepository;
use Nicotec\EmailingBundle\Repository\RecipientRepository;
use Nicotec\EmailingBundle\Repository\SubscriptionRepository;
use Nicotec\EmailingBundle\Util\QueryStatistical;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-campaigns/stat', name: 'campaigns_stat_')]
class CampaignStatController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    /** @deprecated ok */
    #[Route('/general', name: 'general', methods: ['GET'])]
    public function general(CampaignRepository     $campaignRepository,
                            SubscriptionRepository $subscriptionRepository,
                            RecipientRepository    $recipientRepository
    ): JsonResponse
    {
        return $this->json([
            'lastCampaign' => $campaignRepository->getLastCampaign(),
            'nbEmailTotalSend' => $recipientRepository->getStat_NbEmailTotalSend(),
            'nbSubscriptions' => $subscriptionRepository->countSum()['total'],
            'nbCampaignsSend' => $campaignRepository->getStat_NbCampaignsSend(),
            'nbCampaignsNotSend' => $campaignRepository->getStat_NbCampaignsNotSend(),
        ]);
    }

    /** @deprecated  ok */
    #[Route('/month-over-a-years', name: 'monthOverAYears', methods: ['GET'])]
    public function monthOverAYears(CampaignRepository $campaignRepository): JsonResponse
    {
        return $this->json($campaignRepository->getStat_MonthOverAYears()->toArray());
    }

    /** @deprecated  ok */
    #[Route('/donut/{campaign}', name: 'donut', methods: ['GET'])]
    public function donut(Campaign $campaign, CampaignRepository $campaignRepository): JsonResponse
    {
        return $this->json($campaignRepository->getStat_Donut($campaign)->toArray());
    }

    #[Route('/nb/{campaignId}', name: 'nb', methods: ['GET'])]
    public function statNb(Campaign $campaign): JsonResponse
    {
//        $data = [
//            'nbSingleClickCount' => $cr->getNbSingleClickCount($campaignId),
//            'percentSingleClick' => $cr->getPercentSingleClick($campaignId),
//            'nbClick' => $cr->getNbClick($campaignId),
//            'nbRead' => $cr->getNbRead($campaignId),
//            'nbFailed' => $cr->getNbFailed($campaignId),
//            'nbRecipientTotal' => $cr->getNbRecipientTotal($campaignId),
//            'percentRead' => $cr->getPercentRead($campaignId),
//            'percentFailed' => $cr->getPercentFailed($campaignId),
//            'nbNotRead' => $cr->getNbNotRead($campaignId),
//            'nbNotClick' => $cr->getNbNotClick($campaignId),
//        ];

        $dateStart = $campaign->getDateSubmit() ?? date_create();
        $dateEnd = clone $dateStart;
        $dateEnd->add(new DateInterval('P1M'));

        $qs = (new QueryStatistical())
            ->setUnit(QueryStatistical::UNIT_MONTH)
            ->setPeriod(2)
            ->setCampaign($campaign)
            ->setIsProvider(true)
            ->setDateStart($dateStart)
            ->setDateEnd($dateEnd)
            ->setIsOneResult()
            ->execute();

        $results = $this->em->getRepository(Campaign::class)->getByPeriod($qs);

        return $this->json($results);
    }

    /** @deprecated  ok */
    #[Route('/hours/{campaign}', name: 'hours', methods: ['GET'])]
    public function statHours(Campaign $campaign): JsonResponse
    {
        $results = $this->em->getRepository(Campaign::class)->getStat_OpenByHours($campaign);

        return $this->json($results);
    }

    #[Route('/graph/read/{campaignId}', name: 'graphRead', methods: ['GET'])]
    public function statGraphRead(string $campaignId): JsonResponse
    {
        $results = $this->em->getRepository(Campaign::class)->getReadByTime($campaignId, 40);

        return $this->json($results);
    }

    //@todo
    #[Route('/graph/period', name: 'graphPeriod', methods: ['GET'])]
    public function statGraphPeriod(Request $request): JsonResponse
    {
//        $dateEnd = date_create('2016-02-19 00:00:00');
//        $dateStart = clone $dateEnd;
//        $dateStart->sub(new \DateInterval('PT24H'));
//        $unit = CampaignRepository::HOUR;

        $dateEnd = date_create();
        $dateStart = clone $dateEnd;
        $dateStart->sub(new DateInterval('P2Y'));
        $unit = CampaignRepository::YEAR;
        $period = 1;

        $results = $this->em->getRepository(Campaign::class)->getStatByBetweenDate([
            'dateStart' => $dateStart,
            'dateEnd' => $dateEnd,
            'unit' => $unit,
            'period' => $period,
        ]);

        return $this->json($results);
    }

    #[Route('/total-email', name: 'totalEmail', methods: ['GET'])]
    public function statTotalEmail(): JsonResponse
    {
        $results = $this->em->getRepository(Campaign::class)->getTotalEmail();

        return $this->json($results);
    }

    /** @deprecated ok */
    #[Route('/links/{campaign}', name: 'links', methods: ['GET'])]
    public function statLinks(Campaign $campaign, LinkCampaignLangRepository $linkCampaignLangRepository)
    {
        $results = [];

        foreach ($campaign->getCampaignLangs() as $a => $campaignLang) {
            $results[$a] = [
                'campaignLang' => $campaignLang->getId(),
                'stats' => $linkCampaignLangRepository->statClicks($campaignLang)
            ];

            return $this->json($results);
        }
    }
}






















