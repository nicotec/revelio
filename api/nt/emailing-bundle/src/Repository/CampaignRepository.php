<?php

namespace Nicotec\EmailingBundle\Repository;

use DateTime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Repository\Campaign\CampaignCreateTrait;
use Nicotec\EmailingBundle\Repository\Campaign\CampaignsStatTrait;
use Nicotec\EmailingBundle\Repository\Campaign\CampaignStatTrait;
use Nicotec\EmailingBundle\Services\Directory;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;
use Nicotec\EmailingBundle\Util\CampaignStateEnum;
use SplFileObject;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

class CampaignRepository extends ServiceEntityRepository
{
    const HOUR = 'hour';
    const DAY = 'day';
    const MONTH = 'month';
    const YEAR = 'year';

    use CampaignCreateTrait;
    use CampaignStatTrait;
    use CampaignsStatTrait;

    public function __construct(ManagerRegistry        $registry,
                                private DomHtmlAnalyse $htmlAnalyse,
                                private Directory      $directory,
    )
    {
        parent::__construct($registry, Campaign::class);
    }

    /** @return Campaign[] */
    public function stillToSendCampaign(bool $force = false): array
    {
        $query = $this->createQueryBuilder('a');

        if ($force === false) {
            $query->where('a.state = ' . CampaignStateEnum::MUST_BE_SENT->value);
        } else {
            $query->where('a.state = ' . CampaignStateEnum::MUST_BE_SENT->value .
                ' OR a.state = ' . CampaignStateEnum::MUST_BE_SENT_FORCE->value);
        }

        $query->andWhere('a.dateSubmit <= :dateSubmit');
        $query->setParameter('dateSubmit', new DateTime());

        $query->andWhere('a.isTest = :false');
        $query->andWhere('a.isBasket = :false');
        $query->setParameter('false', false);

        return $query->orderBy('a.dateSubmit', 'ASC')
            ->getQuery()
            ->execute();
    }

    /**
     * @throws NonUniqueResultException
     */
    public function getLastCampaign(): ?Campaign
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.dateSubmit <= :dateSubmit')
            ->andWhere('a.dateSubmit IS NOT NULL')
            ->andWhere('a.isTest = 0')
            ->setParameter('dateSubmit', date_create())
            ->setMaxResults(1)
            ->orderBy('a.id', 'desc')
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function export(string $campaignId): ?SplFileInfo
    {
        $interval = 1000;
        $campaign = $this->find($campaignId);

        $nbRecipient = $this->_em->getRepository(Recipient::class)->count(['campaign' => $campaign]);

        $qbRecipient = $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->where('a.campaign = :campaign')
            ->orderBy('a.isVip', 'DESC')
            ->setParameter('campaign', $campaign);

        $linkClicks = $this->_em->getRepository(LinkClick::class)->createQueryBuilder('a')
            ->select('a.id as id, recipient.email as email, linkCampaignLang.urlOrigin as urlOrigin')
            ->leftJoin('a.recipient', 'recipient')
            ->leftJoin('a.linkCampaignLang', 'linkCampaignLang')
            ->where('recipient.campaign = :campaign')
            ->setParameter('campaign', $campaign)
            ->getQuery()
            ->getArrayResult();

        $linkClickRecipients = [];
        foreach ($linkClicks as $linkClick) {
            $linkClickRecipients[$linkClick['email']]['urls'][] = $linkClick['urlOrigin'];
        }

        $pathName = $this->directory->getStorageExport();
        $file = 'emailing_' . $campaign->getId() . '_' . date('Y-m-d_H:i:s') . '.csv';
        $fileName = $pathName . '/' . $file;

        $fileSystem = new Filesystem();
        if ($fileSystem->exists($fileName)) {
            $fileSystem->remove($fileName);
        }

        $file = new SplFileObject($fileName, 'w');
        $file->setCsvControl(';');

        $nbPage = ceil($nbRecipient / $interval);

        $file->fputcsv([
            'email', 'firstname', 'lastname', 'open', 'date read',
            'unsubscribed', 'date send', 'send failed',
            'nb click', 'urls click'
        ]);

        $replace = function ($element) {
            return str_replace([';', '\\'], [',', '|'], $element);
        };

        $separator = ';';
        for ($i = 0; $i < $nbPage; $i++) {
            $texts = '';
            $recipients = $qbRecipient
                ->select('a.email, a.firstname, a.lastname,
                a.isOpened, a.dateRead, a.isUnsubscribed,
                a.dateSend,a.isFailed')
                ->setFirstResult($i * $interval)
                ->setMaxResults(($i * $interval) + $interval)
                ->getQuery()
                ->getArrayResult();

            foreach ($recipients as $recipient) {
                $texts .= $recipient['email'];
                $texts .= $separator . $replace($recipient['firstname']);
                $texts .= $separator . $replace($recipient['lastname']);
                $texts .= $separator . ($recipient['isOpened'] ? '1' : '0');
                $texts .= $separator . ($recipient['dateRead'] ? $recipient['dateRead']->format('Y-m-d H:i') : '');
                $texts .= $separator . ($recipient['isUnsubscribed'] ? '1' : '0');
                $texts .= $separator . ($recipient['dateSend'] ? $recipient['dateSend']->format('Y-m-d H:i') : '');
                $texts .= $separator . ($recipient['isFailed'] ? '1' : '0');

                if (isset($linkClickRecipients[$recipient['email']]['urls'])) {
                    $texts .= $separator . count($linkClickRecipients[$recipient['email']]['urls']);
                    $texts .= $separator . implode(' ', $replace($linkClickRecipients[$recipient['email']]['urls']));
                } else {
                    $texts .= $separator . '0';
                    $texts .= $separator . '';
                }

                $texts .= PHP_EOL;
            }

            $fileSystem->appendToFile($fileName, $texts);
        }

        foreach ((new Finder())->in($pathName)->name($file)->files() as $item) {
            return $item;
        }

        return null;
    }

    public function relaunch(string $campaignId, DateTime $dateSubmit): bool
    {
        $maxResults = 1000;
        $campaign = $this->find($campaignId);

        $campaignNew = (clone $campaign)->setDateSubmit($dateSubmit);

        $this->_em->persist($campaignNew);
        $this->_em->flush();

        $campaignNewId = $campaignNew->getId();

        $dateNowFormat = date_create()->format('YmdHis');

        $copiedFields = [
            'campaignId' => $campaignNewId,
            'modelName' => 'modelName',
            'modelId' => 'modelId',
            'slug' => 'slug',
            'email' => 'email',
            'firstname' => 'firstname',
            'lastname' => 'lastname',
            'language' => 'language',
            'priority' => 'priority',
            'isVip' => 'isVip',
            'vipDescription' => 'vipDescription',
            'created' => $dateNowFormat,
            'updated' => $dateNowFormat,
        ];

        $this->_em->getConnection()->executeQuery('INSERT INTO recipient '
            . '(' . implode(',', array_keys($copiedFields)) . ') ('
            . 'select ' . implode(',', array_values($copiedFields))
            . ' from recipient where campaign_id = ' . $campaignId . ')');

        foreach ($campaign->getCampaignLangs() as $campaignLang) {
            $campaignLangNew = (clone $campaignLang);
            $campaignLangNew->setCampaign($campaignNew);
            $this->_em->persist($campaignLangNew);

            foreach ($campaignLang->getImages() as $image) {
                $imageNew = (clone $image);
                $imageNew->setCampaignLang($campaignLangNew);
                $this->_em->persist($imageNew);
            }

            foreach ($campaignLang->getLinkCampaignLangs() as $linkCampaignLang) {
                $linkCampaignLangNew = (clone $linkCampaignLang);
                $linkCampaignLangNew->setCampaignLang($campaignLangNew);
                $this->_em->persist($linkCampaignLangNew);
            }

            foreach ($campaignLang->getAttachments() as $attachment) {
                $attachmentNew = (clone $attachment);
                $attachmentNew->setCampaignLang($campaignLangNew);
                $this->_em->persist($attachmentNew);
            }
        }
    }
}
