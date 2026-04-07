<?php

namespace Nicotec\EventBundle\Util;

use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\EventLang;
use Nicotec\EventBundle\Entity\UserClub;

class CalendarLinkGenerator
{
    const GOOGLE_CALENDAR_URL = 'https://www.google.com/calendar/render?action=TEMPLATE';

    private function getEventLang(UserClub $userClub, Event $event): EventLang
    {
        foreach ($event->getEventLangs() as $eventLang) {
            if ($eventLang->getLanguage() === $userClub->getLanguage()) {
                return $eventLang;
            }
        }

        return $event->getEventLangs()[0];
    }

    private function getText(UserClub $userClub, Event $event): ?string
    {
        $eventLang = $this->getEventLang($userClub, $event);
        $limit = 50;

        if ($eventLang->getSubject()) {
            if (strlen($eventLang->getSubject()) >= $limit) {
                return substr($eventLang->getSubject(), 0, $limit) . '...';
            } else {
                return $eventLang->getSubject();
            }
        }

        return null;
    }

    private function getDetails(UserClub $userClub, Event $event): ?string
    {
        $eventLang = $this->getEventLang($userClub, $event);
        $limit = 200;

        if ($eventLang->getTextHtml()) {
            if (strlen($eventLang->getTextHtml()) >= $limit) {
                return substr(strip_tags($eventLang->getTextHtml()), 0, $limit) . '...';
            } else {
                return strip_tags($eventLang->getTextHtml());
            }
        }

        return null;
    }

    private function getLocation(Event $event): ?string
    {
        return trim($event->getAddressStreet()
            . ' ' . $event->getAddressAdditional()
            . ' ' . $event->getZipcode()
            . ' ' . $event->getCity()
            . ' ' . $event->getCountry());
    }

    public function urlGoogle(UserClub $userClub, Event $event): string
    {
        return self::GOOGLE_CALENDAR_URL
            . '&text=' . $this->getText($userClub, $event)
            . '&dates=' . $event->getDateEventStart()->format('Ymd') . 'T' . $event->getDateEventStart()->format('Hi') . '00Z'
            . '/' . $event->getDateEventEnd()->format('Ymd') . 'T' . $event->getDateEventEnd()->format('Hi') . '00Z'
            . '&location=' . $this->getLocation($event)
            . '&details=' . $this->getDetails($userClub, $event);
    }
}
