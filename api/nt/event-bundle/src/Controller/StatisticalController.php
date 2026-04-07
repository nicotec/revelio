<?php

namespace Nicotec\EventBundle\Controller;

use Nicotec\EventBundle\Repository\EventRepository;
use Nicotec\EventBundle\Repository\UserClubRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntevent-statistical', name: 'events_')]
class StatisticalController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard', methods: ['GET'])]
    public function dashboard(EventRepository $eventRepository, UserClubRepository $userClubRepository): JsonResponse
    {
        return $this->json([
            'eventsIsValid' => $eventRepository->getEventsDashboard(),
            'eventsInProgress' => $eventRepository->getEventsInProgress(),
            'eventsOnline' => $eventRepository->getEventsOnline(),
            'eventsPast' => $eventRepository->getEventsPast(),
            'nbInscriptionNew' => $userClubRepository->getNbInscriptionNew(),
        ]);
    }
}
