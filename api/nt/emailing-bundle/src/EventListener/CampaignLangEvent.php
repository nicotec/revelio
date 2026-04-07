<?php

namespace Nicotec\EmailingBundle\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Services\Directory;

/**
 * @deprecated -> delete si ça marche
 */
class CampaignLangEvent
{
    public function __construct(private Directory $directory/*, private HtmlAnalyse $htmlAnalyse*/)
    {
    }

//    public function postPersist(CampaignLang $campaignLang, LifecycleEventArgs $event): void
//    {
//        $this->htmlAnalyse->ini($campaignLang);
//    }
//
//    public function postUpdate(CampaignLang $campaignLang, LifecycleEventArgs $event): void
//    {
//        $this->htmlAnalyse->ini($campaignLang);
//    }

    public function postRemove(CampaignLang $campaignLang, LifecycleEventArgs $event): void
    {
        $this->directory->delDirCampaignLang($campaignLang);
    }
}
