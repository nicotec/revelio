<?php

namespace Nicotec\EventBundle\Repository;

use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\EventLang;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EventLangRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EventLang::class);
    }

    public function addLanguage(Event $event, string $language): EventLang
    {
        $eventLang = $this->findOneBy(['event' => $event, 'language' => $language]);

        if (!$eventLang) {
            $eventLang = new EventLang();
            $eventLang->setEvent($event);
            $eventLang->setLanguage($language);
            $eventLang->setSubject("***" . $language . "***");
            $eventLang->setTextHtml("***" . $language . "***");

            $this->_em->persist($eventLang);
            $this->_em->flush();
        }

        return $eventLang;
    }

    public function getEventLangBy(Event $event, string $language = null): EventLang
    {
        $eventLang = $this->findOneBy([
            'event'    => $event,
            'language' => $language,
        ]);

        if (!$eventLang) {
            $eventLang = $this->findOneBy([
                'event' => $event,
            ]);
        }

        return $eventLang;
    }
}
