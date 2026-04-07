<?php

namespace Nicotec\EmailingBundle\Repository\Campaign;

use DateInterval;
use DateTime;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Services\Directory;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;
use Nicotec\EmailingBundle\Util\CampaignStateEnum;

trait CampaignStatTrait
{
    private Directory $directory;
    private DomHtmlAnalyse $htmlAnalyse;

    public function updateStateAndIsValid(Campaign $campaign): void
    {
        $errors = [];

        $campaign->setIsValidForSent(true);
        $campaign->setErrors([]);

        foreach ($campaign->getCampaignLangs() as $campaignLang) {
            if ($campaignLang->getErrors()) {
                $errors['campaignLang'][] = $campaignLang->getErrors();
            }

            foreach ($campaignLang->getImages() as $image) {
                if (!$image->getIsHttpError()) {
                    $errors['image'][] = $image->getUrlOrigin();
                }
            }

            foreach ($campaignLang->getLinkCampaignLangs() as $linkCampaignLang) {
                if (!$linkCampaignLang->getIsHttpError()) {
                    $errors['linkCampaignLang'][] = $linkCampaignLang->getUrlOrigin();
                }
            }

            foreach ($campaignLang->getAttachments() as $attachment) {
                if (!$attachment->getIsVirus()) {
                    $errors['attachment'][] = $attachment->getFilename();
                }
            }
        }

        if ($campaign->getState() < CampaignStateEnum::SEND_ON_PAUSE->value) {
//            $campaign->setState(count($errors) === 0 ? CampaignStateEnum::MUST_BE_SENT->value : CampaignStateEnum::MUST_BE_SENT_FORCE->value);
            $campaign->setIsValidForSent(false);
            $campaign->setErrors($errors);

            $this->_em->flush();
        }
    }

    public function getNbRecipientTotal(string $campaignId): int
    {
        $campaign = $this->find($campaignId);

        return $this->_em->getRepository(Recipient::class)->count(['campaign' => $campaign]);
    }

    public function getNbClick(string $campaignId): int
    {
        $campaign = $this->find($campaignId);

        return $this->_em->getRepository(LinkClick::class)->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->leftJoin('a.recipient', 'recipient')
            ->where('recipient.campaign = :campaign')
            ->setParameter('campaign', $campaign)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getNbSingleClickCount(string $campaignId): int
    {
        $campaign = $this->find($campaignId);

        return $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->distinct(true)
            ->leftJoin('a.linkClicks', 'linkClicks')
            ->where('a.campaign = :campaign')
            ->andWhere('linkClicks.id IS NOT NULL')
            ->orderBy('a.id')
            ->setParameter('campaign', $campaign)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getPercentSingleClick(string $campaignId): float
    {
        $campaign = $this->find($campaignId);

        $recipientTotalCount = (int)$this->_em->getRepository(Recipient::class)->count(['campaign' => $campaign]);

        if ($recipientTotalCount > 0) {
            return round($this->getNbSingleClickCount($campaignId) * 100 / $recipientTotalCount, 2);
        }

        return 0;
    }

    public function getNbRead(string $campaignId): float
    {
        $campaign = $this->find($campaignId);

        return $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.isRead = :isRead')
            ->andWhere('a.campaign = :campaign')
            ->setParameters([
                'isRead' => true,
                'campaign' => $campaign,
            ])
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getNbFailed(string $campaignId): float
    {
        $campaign = $this->find($campaignId);

        return $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.isRejected = :isRejected')
            ->andWhere('a.isFailed = :isFailed')
            ->andWhere('a.campaign = :campaign')
            ->setParameters([
                'isRejected' => true,
                'isFailed' => true,
                'campaign' => $campaign,
            ])
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getReadByTime(string $campaignId, int $limit = 25, string $interval = 'PT1H'): array
    {
        $campaign = $this->find($campaignId);
        $results = [
            'categories' => [],
            'data' => [],
        ];

        /** @var DateTime $dateSubmit */
        if ($dateSubmit = $campaign->getDateSubmit()) {
            $dateSubmit->setTime($dateSubmit->format('H'), 0);

            $dateInterval = new DateInterval($interval);

            $dateNow = clone $dateSubmit;
            $dateNowPlus = clone $dateNow;
            $dateNow->sub($dateInterval);

            $qbRecipientRead = $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
                ->select('COUNT(a.id)')
                ->where('a.isRead = :isRead')
                ->andWhere('a.dateRead IS NOT NULL')
                ->andWhere('a.campaign = :campaign');

            for ($i = 0; $i < $limit; $i++) {
                $qbRecipientRead
                    ->andWhere($this->_em->getExpressionBuilder()->between('a.dateRead', ':first', ':last'))
                    ->setParameters([
                        'first' => $dateNow,
                        'last' => $dateNowPlus,
                        'isRead' => true,
                        'campaign' => $campaign,
                    ]);

                if ((string)$dateNow->format('Hi') === (string)'0000') {
                    $dd = $dateNow->format('M/d');
                } else {
                    $dd = $dateNow->format('H:00');
                }

                $results['categories'][] = $dd;
                $results['data'][] = $qbRecipientRead->getQuery()->getSingleScalarResult();

                $dateNow->add($dateInterval);
                $dateNowPlus->add($dateInterval);
            }
        }

        return $results;
    }

    public function getPercentRead(string $campaignId): int
    {
        return $this->getNbRecipientTotal($campaignId) > 0 ?
            round($this->getNbRead($campaignId) * 100 / $this->getNbRecipientTotal($campaignId), 2) : 0;

    }

    public function getPercentFailed(string $campaignId): int
    {
        return $this->getNbRecipientTotal($campaignId) > 0 ?
            round($this->getNbFailed($campaignId) * 100 / $this->getNbRecipientTotal($campaignId), 2) : 0;

    }

    public function getNbNotRead(string $campaignId): int
    {
        return $this->getNbRecipientTotal($campaignId) - $this->getNbRead($campaignId);

    }

    public function getNbNotClick(string $campaignId): int
    {
        return $this->getNbRecipientTotal($campaignId) - $this->getNbClick($campaignId);
    }
}
