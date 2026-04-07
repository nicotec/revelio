<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EmailingBundle\Entity\External\NtEmailingAll;
use Nicotec\EmailingBundle\Entity\Recipient;
use DateInterval;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Subscription;
use Nicotec\EmailingBundle\Repository\Recipient\RecipientCrudTrait;
use Nicotec\EmailingBundle\Repository\Recipient\RecipientSendTrait;
use Nicotec\EmailingBundle\Services\HeaderRead;

class RecipientRepository extends ServiceEntityRepository
{
    use RecipientSendTrait;
    use RecipientCrudTrait;

    //use RecipientStatTrait;

    public function __construct(ManagerRegistry    $registry,
                                private HeaderRead $headerRead,
    )
    {
        parent::__construct($registry, Recipient::class);
    }

    public function getStat_NbEmailTotalSend(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->leftJoin('a.campaign', 'campaign')
            ->where('campaign.isTest = 0')
            ->andWhere('a.isSend = 1')
            ->andWhere('campaign.dateSubmit < :dateSubmit')
            ->setParameters([
                'dateSubmit' => date_create()
            ])
            ->getQuery()
            ->setResultCacheLifetime(300)
            ->getSingleScalarResult();
    }

    public function read(Recipient $recipient): void
    {
        if (!$recipient->getIsRead()) {
            $recipient
                ->setIsRead(true)
                ->setDateRead(date_create());
        }

        if (!$recipient->getWebBrowser()) {
            //header
            $recipient
                ->setWebBrowser($this->headerRead->getBrowser())
                ->setWebBrowserVersion($this->headerRead->getBrowserVersion())
                ->setWebBrowserLanguage($this->headerRead->getAcceptLanguage())
                ->setWebPlatform($this->headerRead->getPlatform())
                ->setWebIsMobile($this->headerRead->isMobile())

                //geoIp
                ->setWebIsGeoIp($this->headerRead->isGeoIp())
                ->setWebIsProxy($this->headerRead->isProxy());

            if (!$this->headerRead->isProxy()) {
                $recipient
                    ->setWebLatitude($this->headerRead->getLatitude())
                    ->setWebLongitude($this->headerRead->getLongitude())
                    ->setWebCountryCode($this->headerRead->getCountryCode())
                    ->setWebContinentCode($this->headerRead->getContinentCode())
                    ->setWebRegion($this->headerRead->getRegion())
                    ->setWebRegionName($this->headerRead->getRegionName())
                    ->setWebCity($this->headerRead->getCity())
                    ->setWebZipcode($this->headerRead->getZipcode());
            }
        }

        $this->_em->flush($recipient);
    }

    public function getEntityCrm(Recipient $recipient): ?object
    {
        return $this->_em->getRepository($recipient->getModelName())->find($recipient->getModelId());
    }

    /**
     * @return Subscription[]
     * @todo
     */
    public function getSubscriptionsByRecipient(Recipient $recipient): array
    {
        /** @var NtEmailingAll $recipientCrm */
        $recipientCrm = $this->getEntityCrm($recipient);
        $subs = [];

        if (method_exists($recipientCrm, 'getNtEmSubscriptions')) {
//            return $recipientCrm->getNtEmSubscriptions();

            foreach ($recipientCrm->getNtEmSubscriptions() as $ntEmSubscription) {
                $subs[$ntEmSubscription->getId()] = $ntEmSubscription;
            }
        }


        return $subs;
    }

    public function updateBounce(Bounce $bounce): void
    {
        if (!$bounce->getIsWhitelist()) {
            /** @var Recipient[] $recipients */
            $recipients = $this->createQueryBuilder('a')
                ->andWhere('a.email = :email')
                ->andWhere($this->_em->getExpressionBuilder()->between('a.dateSend', ':dateMin', ':dateReceived'))
                ->setParameters([
                    'email' => $bounce->getEmail(),
                    'dateMin' => $bounce->getDateReceived()->sub(new DateInterval('P3D')),
                    'dateReceived' => $bounce->getDateReceived(),
                ])
                ->getQuery()
                ->execute();

            foreach ($recipients as $recipient) {
//                echo('--------------------' . $recipient->getId() . "\n\r");

                $recipient->setBounce($bounce);

                if ($bounce->getIsComplaint()) {
                    $recipient->setIsComplaint(true);
                } else {
                    $recipient->setIsFailed(true);
                }
            }

            $this->_em->flush();
        }
    }
}
