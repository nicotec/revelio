<?php

namespace Nicotec\EmailingBundle\Repository;

use Doctrine\Common\Collections\Collection;
use JetBrains\PhpStorm\Deprecated;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Recipient;

class CampaignLangRepository extends ServiceEntityRepository
{
    const DEFAULT = 'default';

    private array $resumes = [];

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CampaignLang::class);
    }

    public function getCampaignLangByRecipient(Recipient $recipient): CampaignLang
    {
        if (!$this->resumes) {
            $campaignLangs = $recipient->getCampaign()->getCampaignLangs();

            foreach ($campaignLangs as $campaignLang) {
                if ($campaignLang->getIsLanguageDefault()) {
                    $this->resumes[self::DEFAULT] = $campaignLang;
                }

                $this->resumes[$campaignLang->getLanguage()] = $campaignLang;
            }

            if (!isset($this->resumes[self::DEFAULT])) {
                $this->resumes[self::DEFAULT] = $campaignLangs->first();
            }
        }

        if (isset($this->resumes[$recipient->getLanguage()])) {
            return $this->resumes[$recipient->getLanguage()];
        }

        return $this->resumes[self::DEFAULT];
    }

    #Correction langue défaut
    public function getCampaignLangsAndCheck(Campaign $campaign): void
    {
        $campaignLang = $this->createQueryBuilder('a')
            ->where('a.campaign = :campaign')
            ->andWhere('a.isLanguageDefault = :isLanguageDefault')
            ->setParameters([
                'campaign' => $campaign,
                'isLanguageDefault' => true,
            ])
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if (!$campaignLang) {
            $campaignLang = $this->createQueryBuilder('a')
                ->where('a.campaign = :campaign')
                ->setParameter('campaign', $campaign)->orderBy('a.created', 'ASC')
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            $campaignLang->setIsLanguageDefault(true);
        }
    }
}
