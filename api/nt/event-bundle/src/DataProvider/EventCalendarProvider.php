<?php

namespace Nicotec\EventBundle\DataProvider;

use ApiPlatform\Core\DataProvider\CollectionDataProviderInterface;
use ApiPlatform\Core\DataProvider\ItemDataProviderInterface;
use ApiPlatform\Core\DataProvider\RestrictedDataProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Generator;
use Nicotec\EventBundle\Entity\Custom\EventCalendar;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\Inscription;
use Nicotec\EventBundle\Entity\Person;
use Nicotec\EventBundle\Services\Directory;

/** @deprecated */
//export function getEventCalendars(params = {}) {
//    return jwtAxios.get(`${prefix}event-calendars`, params);
//}
//
///** @deprecated */
//export function getEventCalendar(id, params = {}) {
//    return jwtAxios.get(`${prefix}event-calendars/${id}`, params);
//}

class EventCalendarProvider /* implements CollectionDataProviderInterface, ItemDataProviderInterface, RestrictedDataProviderInterface */
{
    public function __construct(private EntityManagerInterface $em, private Directory $directory)
    {
    }

    public function supports(string $resourceClass, string $operationName = null, array $context = []): bool
    {
        return $resourceClass === EventCalendar::class;
    }

    public function getItem(string $resourceClass, $id, string $operationName = null, array $context = []): EventCalendar
    {
        $event = $this->em->getRepository(Event::class)->find($id);

        $eventCalendar = new EventCalendar();

        $this->setData($eventCalendar, $event);

        return $eventCalendar;
    }

    public function getCollection(string $resourceClass, string $operationName = null): Generator
    {
        /** @var Event[] $events */
        $events = $this->em->getRepository(Event::class)->findAll();

        foreach ($events as $event) {
            $eventCalendar = new EventCalendar();
            $eventCalendar->id = $event->getId();

            $this->setData($eventCalendar, $event);

            yield $eventCalendar;
        }
    }

    private function setData(EventCalendar $eventCalendar, Event $event): void
    {
        $eventRepository = $this->em->getRepository(Event::class);

        $titles = [];
        foreach ($event->getEventLangs() as $eventLang) {
            $titles[] = [
                'language' => $eventLang->getLanguage(),
                'subject' => $eventLang->getSubject(),
            ];
        }

        $eventCalendar->id = $event->getId();
        $eventCalendar->titles = $titles;
        $eventCalendar->urlImage = $this->directory->getUrlEvent($event, '/' . $event->getImage());
        $eventCalendar->start = $event->getDateEventStart();
        $eventCalendar->end = $event->getDateEventEnd();
        $eventCalendar->isOnline = $event->getIsOnline();
        $eventCalendar->isInscriptionOpen = $eventRepository->isInscriptionOpen($event);
        $eventCalendar->isInscriptionAvailable = $eventRepository->isInscriptionAvailable($event);
        $eventCalendar->isEnd = $eventRepository->isEnd($event);
        $eventCalendar->nbInscription = $this->em->getRepository(Inscription::class)->countByEvent($event);
        $eventCalendar->nbPerson = $this->em->getRepository(Person::class)->countByEvent($event);
        $eventCalendar->nbRemainingPlaces = $eventRepository->getNbRemainingPlaces($event);
        $eventCalendar->percentOccupancy = $eventRepository->getPercentOccupancy($event);

        $color = 'dark';
        if ($event->getDateEventStart() > date_create()) {
            $color = 'success';
        }

        $eventCalendar->className = 'bg-' . $color . ' text-white';
//        $eventCalendar->style = 'background: #cc0000';
        //@todo
        $eventCalendar->isLastPlaces = 0;
    }
}
