<?php

namespace Nicotec\EmailingBundle\State;

use Doctrine\ORM\EntityManagerInterface;
use Elastica\Document;
use Nicotec\EmailingBundle\Elastic\ManagerElastic;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Services\Directory;

/**
 * @deprecated  or todo : elactic
 */
class CampaignElastic
{
    const INDEX_NAME = 'campaign_el';

    public function __construct(private EntityManagerInterface $em,
                                private Directory              $directory,
                                private ManagerElastic         $managerElastic,
    )
    {
    }

    public function supports($data): bool
    {
        return false;
        return $data instanceof Campaign;
    }

    /**
     * @param Campaign $data
     */
    public function persist($data)
    {
        $this->em->getRepository(Campaign::class)->updateStateAndIsValid($data);
        //$this->persistElastic($data);
    }

    /**
     * @param Campaign $data
     */
    public function remove($data)
    {
        $this->directory->delDirCampaign($data);
        //$this->removeElastic($data);
    }

    public function resumable(array $context = []): bool
    {
        return true;
    }

    private function removeElastic(Campaign $data): void
    {
        $this->managerElastic->getClient()->getIndexBuilder()->createIndex(self::INDEX_NAME)->deleteById($data->getId());
    }

    private function persistElastic(Campaign $data): void
    {
        $campaignLangs = '***';
        foreach ($data->getCampaignLangs() as $campaignLang) {
            $br = !$campaignLangs ?? '<br>';
            $campaignLangs = '(' . $campaignLang->getLanguage() . ')'
                . $campaignLang->getSubject()
                . $br;
        }

        $campaign = new CampaignElastic();
        $campaign->id = $data->getId();
        $campaign->countAddress = $data->getCountAddress();
        $campaign->campaignLangs = $campaignLangs;

        $indexer = $this->managerElastic->getClient()->getIndexer();
        $indexer->scheduleIndex(self::INDEX_NAME, new Document($data->getId(), $campaign));
        $indexer->flush();
        $indexer->refresh(self::INDEX_NAME);
    }
}
