<?php

namespace Nicotec\EmailingBundle\Repository\Campaign;

use DateTime;
use Doctrine\ORM\QueryBuilder;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignCategory;
use Nicotec\EmailingBundle\Entity\Provider;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Util\GraphStatFormat;
use Nicotec\EmailingBundle\Util\QueryStatistical;

trait CampaignsStatTrait
{
    //<<<ALL---------------------------------------------------------------------------------------
    public function getStat_NbCampaignsSend(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.isTest = 0')
            ->andWhere('a.dateSubmit < :dateSubmit')
            ->setParameters([
                'dateSubmit' => date_create()
            ])
            ->getQuery()
            ->setResultCacheLifetime(300)
            ->getSingleScalarResult();
    }

    public function getStat_NbCampaignsNotSend(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.isTest = 0')
            ->andWhere('a.dateSubmit >= :dateSubmit')
            ->setParameters([
                'dateSubmit' => date_create()
            ])
            ->getQuery()
            ->setResultCacheLifetime(300)
            ->getSingleScalarResult();
    }
    //>>>ALL---------------------------------------------------------------------------------------

    //<<<QueryStatistical---------------------------------------------------------------------------------------
    public function getStat_Custom(QueryStatistical $qs): GraphStatFormat
    {
        return $this->getByPeriod($qs->execute());
    }

    public function getByPeriod(QueryStatistical $qs): GraphStatFormat
    {
        $results = [];
        $dates = [];
        $expr = $this->_em->getExpressionBuilder();

        $percent = function (int $total, int $nb, int $precision = 2) {
            return $total > 0 ? round($nb * 100 / $total, $precision) : 0;
        };

        //$qbCS = function () use ($dateA, $dateB, $wheres) {
        //    return $this->qbCampaignsSent($dateA, $dateB, $wheres);
        //};
        //

        for ($i = 0; $i < $qs->getPeriod(); $i++) {
            if ($qs->getDateStartInterval() >= $qs->getDateEnd() || $qs->getDateStartInterval() > date_create()) {
                break;
            }

            //$results['nbCampaigns'][$i] = $qbCS()->getQuery()->getSingleScalarResult();

            $nbTotal = $results['nbTotal'][$i] = $this->statNbTotal($qs);
            $nbWaitingToBeSend = $results['nbWaitingToBeSend'][$i] = $this->statNbWaitingToBeSend($qs);
            $nbRead = $results['nbRead'][$i] = $this->statNbRead($qs);
            $nbUnsubscribed = $results['nbUnsubscribed'][$i] = $this->statNbUnsubscribed($qs);
            $nbClick = $results['nbClick'][$i] = $this->statNbClick($qs);

            //error
            $nbFailed = $results['nbFailed'][$i] = $this->statNbFailed($qs);
            //bounces total
            $nbRejected = $results['nbRejected'][$i] = $this->statNbRejected($qs);
            //bounce details
            $nbBounceSoft = $results['nbBounceSoft'][$i] = $this->statNbBounceSoft($qs);
            $nbBounceHard = $results['nbBounceHard'][$i] = $this->statNbBounceHard($qs);
            $nbComplaint = $results['nbComplaint'][$i] = $this->statNbComplaint($qs);

            $nbNotRead = $results['nbNotRead'][$i] = $nbTotal - $nbRead /*- $nbFailed - $nbRejected @todo ??*/
            ;

            $results['percentWaitingToBeSend'][$i] = $percent($nbTotal, $nbWaitingToBeSend);
            $results['percentRead'][$i] = $percent($nbTotal, $nbRead);
            $results['percentUnsubscribed'][$i] = $percent($nbTotal, $nbUnsubscribed);
            $results['percentClick'][$i] = $percent($nbTotal, $nbClick);
            $results['percentFailed'][$i] = $percent($nbTotal, $nbFailed);
            $results['percentRejected'][$i] = $percent($nbTotal, $nbRejected);
            $results['percentBounceSoft'][$i] = $percent($nbTotal, $nbBounceSoft);
            $results['percentBounceHard'][$i] = $percent($nbTotal, $nbBounceHard);
            $results['percentComplaint'][$i] = $percent($nbTotal, $nbComplaint);

            $results['percentNotRead'][$i] = $percent($nbTotal, $nbNotRead);

            $results['providers'][$i] = [];

            if ($qs->isProvider()) {
                /** @var Provider[] $providers */
                $providers = $this->_em->getRepository(Provider::class)->findAll();
                $providersData = [];

                foreach ($providers as $provider) {
                    $name = $provider->getName();

                    if (count($provider->getExtensions()) === 0) {
                        continue;
                    }

                    $terms = null;
                    foreach ($provider->getExtensions() as $extension) {
                        $terms .= ($terms ? ' OR ' : null) . $expr->like('a.email', $expr->literal('%@' . $extension . '.%'));
                    }

                    $providersData[] = [
                        'name' => $name,
                        'total' => $nbTotalProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms), $qs),
                        'nbRead' => $nbReadProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere('a.isRead = 1'), $qs),
                        'nbUnsubscribed' => $nbUnsubscribedProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere('a.isUnsubscribed = 1'), $qs),
                        'nbClick' => $nbClickProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere('a.isRead = 0'), $qs),
                        'nbFailed' => $nbFailedProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere('a.isFailed = 1'), $qs),
                        'nbRejected' => $nbRejectedProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere('a.isRejected = 1'), $qs),
//                        'nbBounceSoft' => $nbBounceSoftProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere($expr->like('bounce.code', $expr->literal('4.%'))), $qs),
//                        'nbBounceHard' => $nbBounceHardProvider = $this->getRR($this->getRepoRecipient($qs)->andWhere($terms)->andWhere($expr->like('bounce.code', $expr->literal('5.%'))), $qs),
                        'percentRead' => $percent($nbTotalProvider, $nbReadProvider),
                        'percentUnsubscribed' => $percent($nbTotalProvider, $nbUnsubscribedProvider),
                        'percentClick' => $percent($nbTotalProvider, $nbClickProvider),
                        'percentFailed' => $percent($nbTotalProvider, $nbFailedProvider),
                        'percentRejected' => $percent($nbTotalProvider, $nbRejectedProvider),
//                        'percentBounceSoft' => $percent($nbTotalProvider, $nbBounceSoftProvider),
//                        'percentBouncesHard' => $percent($nbTotalProvider, $nbBounceHardProvider),
                    ];
                }

                $results['providers'][$i] = $providersData;
            }

            $dates[] = $qs->getLegendFormat($qs->getDateStartInterval());

            $qs->addDateIntervalAuto();

            if ($qs->isOneResult()) {
                break;
            }
        }

        if ($qs->isOneResult()) {
            $resultsOne = [];

            foreach ($results as $index => $result) {
                $resultsOne[$index] = $result[0];
            }

            $results = $resultsOne;
        }

        return new GraphStatFormat($qs->getUnit(), $dates, $results, $qs->isOneResult());
    }

    public function statNbTotal(QueryStatistical $qs): int
    {
        return $this->getRR($this->getRepoRecipient($qs)
//            ->andWhere('a.isSend = 1')
            , $qs);
    }

    public function getRR(QueryBuilder $qb, QueryStatistical $qs): int
    {
        return $qb->getQuery()->setResultCacheLifetime($qs->getCache())->getSingleScalarResult();
    }

    private function getRepoRecipient(QueryStatistical $qs): QueryBuilder
    {
        $qb = $this->_em->getRepository(Recipient::class)->createQueryBuilder('a');
        $qb->select($qb->expr()->countDistinct('a.id'));

        if ($qs->getCampaign()) {
            $qb->andWhere('a.campaign = :campaign')
                ->setParameter('campaign', $qs->getCampaign());
        }

        if ($qs->getFieldNameDate()) {
            $qb->andWhere($qb->expr()->between('a.' . $qs->getFieldNameDate(), ':dateOne', ':dateTwo'))
                ->setParameter('dateOne', $qs->getDateStartInterval())
                ->setParameter('dateTwo', $qs->getDateEndInterval());
        }

        return $qb;
    }

    public function statNbWaitingToBeSend(QueryStatistical $qs): int
    {
        return $this->getRR($this->getRepoRecipient($qs)
            ->andWhere('a.isSend = 0')
            ->andWhere('a.isFailed = 0')
            ->andWhere('a.isRejected = 0')
            , $qs);
    }

    public function statNbRead(QueryStatistical $qs): int
    {
        return $this->getRR($this->getRepoRecipient($qs)
//            ->andWhere('a.isSend = 1')
            ->andWhere('a.isRead = 1')
            , $qs);
    }

    public function statNbUnsubscribed(QueryStatistical $qs): float
    {
        return $this->getRR($this->getRepoRecipient($qs)
//            ->andWhere('a.isSend = 1')
            ->andWhere('a.isUnsubscribed = 1')
            , $qs);
    }

    public function statNbClick(QueryStatistical $qs): float
    {
        return $this->getRR($this->getRepoRecipient($qs)
            ->leftJoin('a.linkClicks', 'linkClicks')
//            ->andWhere('a.isSend = 1')
            ->andWhere('linkClicks.created IS NOT NULL'), $qs);

//        $qb = $this->_em->getRepository(Recipient::class)->createQueryBuilder('a');
//        $qb->select($qb->expr()->countDistinct('a.id'))
//            ->leftJoin('a.linkClicks', 'linkClicks')
//            ->where('a.isSend = 1')
//            ->andWhere('linkClicks.created IS NOT NULL');
//
//        if ($qs->getCampaign()) {
//            $qb->andWhere('a.campaign = :campaign')
//                ->setParameter('campaign', $qs->getCampaign());
//        }
//
//        if ($qs->getDateStartInterval() && $qs->getDateEndInterval()) {
//            $qb->andWhere($qb->expr()->between('linkClicks.created', ':dateOne', ':dateTwo'))
//                ->setParameter('dateOne', $qs->getDateStartInterval())
//                ->setParameter('dateTwo', $qs->getDateEndInterval());
//        }
//
//        return $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * @todo
     * Bounce Hard + Bounces Soft + Complaints ?????
     */
    public function statNbFailed(QueryStatistical $qs): float
    {
        return $this->getRR($this->getRepoRecipient($qs)
            ->andWhere('a.isFailed = 1')
            , $qs);
    }

    public function statNbRejected(QueryStatistical $qs, ?string $type = null): float
    {
        $qb = $this->getRepoRecipient($qs)->andWhere('a.isRejected = 1');

        if ($type) {
            $qb->leftJoin('a.bounce', 'bounce');
            if ($type === 'soft') {
                $qb->andWhere($qb->expr()->like('bounce.code', $qb->expr()->literal('4.%')));
            }
            if ($type === 'hard') {
                $qb->andWhere($qb->expr()->like('bounce.code', $qb->expr()->literal('5.%')));
            }
            if ($type === 'complaint') {
                $qb->andWhere('a.isComplaint = 1');
            }
        }

        return $this->getRR($qb, $qs);
    }

    public function statNbBounceSoft(QueryStatistical $qs): float
    {
        return $this->statNbRejected($qs, 'soft');
    }

    public function statNbBounceHard(QueryStatistical $qs): float
    {
        return $this->statNbRejected($qs, 'hard');
    }

    public function statNbComplaint(QueryStatistical $qs): float
    {
        return $this->statNbRejected($qs, 'complaint');
    }

    public function getStat_MonthOverAYears(): GraphStatFormat
    {
        $qs = (new QueryStatistical())
            ->setFieldNameDate('dateSend')
            ->setPeriod(12)
            ->setUnit(QueryStatistical::UNIT_MONTH)
            ->execute();

        return $this->getByPeriod($qs);
    }

    public function getStat_Donut(Campaign $campaign): GraphStatFormat
    {
        $qs = (new QueryStatistical())
            ->setUnit(QueryStatistical::UNIT_ALL)
            ->setDateStart($campaign->getDateSubmit())
            ->setIsDateExact(true)
            ->setCampaign($campaign)
            ->setIsOneResult()
            ->setIsProvider(true)
            ->setCache(5)
            ->execute();

        return $this->getByPeriod($qs);
    }

    public function getStat_OpenByHours(Campaign $campaign): GraphStatFormat
    {
        $qs = (new QueryStatistical())
            ->setUnit(QueryStatistical::UNIT_HOUR)
            ->setPeriod(24)
            ->setFieldNameDate('dateRead')
            ->setIsDateExact(true)
            ->setDateStart($campaign->getDateSubmit())
            ->setCampaign($campaign)
            ->setCache(5)
            ->execute();

        return $this->getByPeriod($qs);
    }

    public function getTotalEmail(): array
    {
        $total = $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->getQuery()
            ->setResultCacheLifetime(300)
            ->getSingleScalarResult();

        return [
            'total' => $total,
        ];
    }

    public function statNbIsMobileTrue(QueryStatistical $qs): int
    {
        return $this->getRR($this->getQBStatWeb($qs)->andWhere('a.webIsMobile = 1'), $qs);
    }

    private function getQBStatWeb(QueryStatistical $qs): QueryBuilder
    {
        return $this->getRepoRecipient($qs)
//            ->andWhere('a.isSend = 1')
            ->andWhere('a.webBrowser IS NOT NULL');
    }

    public function statNbIsMobileFalse(QueryStatistical $qs): int
    {
        return $this->getRR($this->getQBStatWeb($qs)->andWhere('a.webIsMobile = 0'), $qs);
    }

    public function statNbIsWindows(QueryStatistical $qs): int
    {
        return $this->getRR($this->getQBStatWeb($qs)->andWhere('a.webBrowser LIKE :browser')->setParameter('browser', '%Win'), $qs);
    }

    public function statNbIsLinux(QueryStatistical $qs): int
    {
        return $this->getRR($this->getQBStatWeb($qs)->andWhere('a.webBrowser LIKE :browser')->setParameter('browser', '%Linux'), $qs);
    }

    public function statNbIsMacos(QueryStatistical $qs): int
    {
        return $this->getRR($this->getQBStatWeb($qs)->andWhere('a.webBrowser LIKE :browser')->setParameter('browser', '%macOS'), $qs);
    }

    //>>>QueryStatistical---------------------------------------------------------------------------------------

    private function qbRecipientsSent(DateTime $dateStart,
                                      DateTime $dateEnd,
                                      DateTime $dateIntervalStart,
                                      DateTime $dateIntervalEnd,
                                      array    $wheres = []
    ): QueryBuilder
    {
//        echo('//'.$dateIntervalStart->format('Y:m:d H:i').'------------'.$dateIntervalEnd->format('Y:m:d H:i'));
        $qb = $this->_em->getRepository(Recipient::class)->createQueryBuilder('a');
        $qb->select($qb->expr()->countDistinct('a.id'))
            ->leftJoin('a.campaign', 'campaign')
            ->leftJoin('a.bounce', 'bounce')
            ->leftJoin('a.linkClicks', 'linkClicks')
//            ->andWhere($this->_em->getExpressionBuilder()->between('campaign.dateSubmit', ':dateStart', ':dateEnd'))
            ->andWhere('campaign.dateSubmit IS NOT NULL')
            ->andWhere($this->_em->getExpressionBuilder()->between('a.dateSend', ':dateIntervalStart', ':dateIntervalEnd'))
            ->andWhere('a.dateSend IS NOT NULL')
            ->setParameters(compact('dateIntervalStart', 'dateIntervalEnd'));

        if (isset($wheres['state'])) {
            $qb->andWhere('campaign.state = :state')->setParameter('state', $wheres['state']);
        }

        if (isset($wheres['isBasket'])) {
            $wheres['isBasket'] ? $qb->andWhere('campaign.isBasket = 1') : $qb->andWhere('campaign.isBasket = 0');
        }

        if (isset($wheres['isTest'])) {
            $wheres['isTest'] ? $qb->andWhere('campaign.isTest = 1') : $qb->andWhere('campaign.isTest = 0');
        }

        if (isset($wheres['campaign'])) {
            $qb->andWhere('a.campaign = :campaign');
            $qb->setParameter('campaign', $wheres['campaign']);
        }

        if (isset($wheres['campaignCategory'])) {
            $qb->andWhere('campaign.campaignCategory = :campaignCategory');
            $qb->setParameter('campaignCategory', $wheres['campaignCategory']);
        }

        return $qb;
    }

    private function qbCampaignsSent(DateTime $dateStart, DateTime $dateEnd, array $wheres = []): QueryBuilder
    {
        $qb = $this->_em->getRepository(Campaign::class)->createQueryBuilder('a');
        $qb->select($qb->expr()->countDistinct('a.id'));

        $qb->andWhere($this->_em->getExpressionBuilder()->between('a.dateSubmit', ':dateStart', ':dateEnd'))
            ->andWhere('a.dateSubmit IS NOT NULL')
            ->setParameters(compact('dateStart', 'dateEnd'));

        if (isset($wheres['state'])) {
            $qb->andWhere('a.state = :state')->setParameter('state', $wheres['state']);
        }

        if (isset($wheres['isBasket'])) {
            $wheres['isBasket'] ? $qb->andWhere('a.isBasket = 1') : $qb->andWhere('a.isBasket = 0');
        }

        if (isset($wheres['isTest'])) {
            $wheres['isTest'] ? $qb->andWhere('a.isTest = 1') : $qb->andWhere('a.isTest = 0');
        }

        if (isset($wheres['campaign']) && $wheres['campaign'] instanceof Campaign) {
            $qb->andWhere('a.id = :id');
            $qb->setParameter('id', $wheres['campaign']->getId());
        }

        if (isset($wheres['campaignCategory']) && $wheres['campaign'] instanceof CampaignCategory) {
            $qb->andWhere('a.campaignCategory = :campaignCategory');
            $qb->setParameter('campaignCategory', $wheres['campaignCategory']);
        }

        return $qb;
    }

//    public function getCampaignsByPeriod($unity = 'm', $duration = '6', DateTime $dateStart = null)
//    {
//        if (!$dateStart) {
//            $dateStart = date_create();
//        }
//
//        $dateStart->format($unity);
//
//        $dateInterval = new DateInterval('P' . $duration . $unity);
//
//        $this->createQueryBuilder('a')
//            ->where('a.dateSubmit < :dateSubmit')
//            ->andWhere('a.state = :state')
//            ->andWhere('a.isTest = :false')
//            ->andWhere('a.isBasket = :false')
//            ->setParameters([
//                'dateSubmit' => date_create(),
//                'state' => CampaignStateEnum::STATE_HAS_BEEN_SENT->value,
//                'false' => false,
//            ])
//            ->getQuery()
//            ->execute()
//            ;
//    }

//    public function getStatGeneral(): array
//    {
//        $dateStart = date_create();
//        $dateEnd = clone $dateStart->sub(new DateInterval('P10Y'));
//
//        return $this->getByPeriod($dateStart, $dateEnd, 'Y', 10);
//    }

//    private function getStatParams($params, $name, $obligatory = true): mixed
//    {
//        if (!isset($params[$name])) {
//            if ($obligatory) {
//                throw new \Exception('"' . $name . '" not found');
//            }
//
//            return null;
//        }
//
//        return $params[$name];
//    }
}
