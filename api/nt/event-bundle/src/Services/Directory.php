<?php

namespace Nicotec\EventBundle\Services;

use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\EventLang;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

class Directory
{
    const DIR_ROOT = '/_event';

    private ?Request $request;

    public function __construct(private RequestStack $requestStack,
                                private ?string      $ntEventStorage,
                                private ?string      $ntEventRelativeUrl,
                                private ?string      $ntEventDomainFull,
    )
    {
    }

    public function getStorage(): string
    {
        return $this->ntEventStorage;
    }

    public function getStorageIntern(): string
    {
        return $this->ntEventStorage . self::DIR_ROOT;
    }

    public function getUrl(): string
    {
        if ($this->ntEventDomainFull) {
            return 'https://' . $this->ntEventDomainFull;
        }

        return $this->requestStack->getCurrentRequest()->getSchemeAndHttpHost();
    }

    public function getUrlRelative(): string
    {
        return $this->ntEventRelativeUrl . self::DIR_ROOT;
    }

    //ModelNewsletter
    public function getDirRelativeEvent(Event $event): string
    {
        return '/' . $event->getId();
    }

    public function getDirEvent(Event $event, ?string $path = null): string
    {
        return $this->getStorageIntern() . '/event/' . $event->getId() . $path;
    }

    public function getUrlEvent(Event $event, ?string $path = null): string
    {
        return $this->getUrlRelative() . '/event/' . $event->getId() . $path;
    }

    public function getDirEventLang(EventLang $eventLang, ?string $path = null): string
    {
        return $this->getStorageIntern() . '/event_lang/' . $eventLang->getId() . $path;
    }

    public function getUrlEventLang(Event $event, ?string $path = null): string
    {
        return $this->getUrlRelative() . '/event/' . $event->getId() . $path;
    }

    //Image
    public function getDirEventImage(Event $event): string
    {
        return $this->getDirEvent($event, '/' . $event->getImage());
    }

//    public function delImageEvent(Image $image): void
//    {
//        $af = $this->dirFileImage($image) . '/' . $image->getUrl();
//
//        $fs = new Filesystem();
//        if ($fs->exists($af)) {
//            $fs->remove($af);
//        }
//
//        $finder = new Finder();
//        if ($finder->in($af)->files()->count() === 0) {
//            $this->delDirCampaignLang($image->getCampaignLang());
//        }
//    }

    public function getStorageExport(): string
    {
        return $this->getStorage() . '/export/emailing/';
    }



//    public function delFileImage(Image $image): void
//    {
//        $af = '';
//
//        $fs = new Filesystem();
//        if ($fs->exists($af)) {
//            $fs->remove($af);
//        }
//
//        $finder = new Finder();
//        if ($finder->in($af)->files()->count() === 0) {
//            $this->delDirCampaignLang($attachment->getCampaignLang());
//        }
//    }
//
//    public function delDirImage(CampaignLang $campaignLang): void
//    {
//        $fs = new Filesystem();
//        $fs->remove($this->dirCampaignLang($campaignLang));
//    }
}
