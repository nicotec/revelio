<?php

namespace Nicotec\EmailingBundle\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Services\Directory;

/**
 * @deprecated -> delete si ça marche
 */
class CampaignEvent
{
    public function __construct(private Directory $directory)
    {
    }

    public function postPersist(Campaign $campaign, LifecycleEventArgs $event): void
    {
        $event->getObjectManager()->getRepository(Campaign::class)->updateStateAndIsValid($campaign);
    }

    public function postUpdate(Campaign $campaign, LifecycleEventArgs $event): void
    {
        $event->getObjectManager()->getRepository(Campaign::class)->updateStateAndIsValid($campaign);
    }

    public function postRemove(Campaign $campaign, LifecycleEventArgs $event): void
    {
        $this->directory->delDirCampaign($campaign);
    }
}
