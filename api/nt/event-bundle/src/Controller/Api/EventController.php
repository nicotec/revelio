<?php

namespace Nicotec\EventBundle\Controller\Api;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\Inscription;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Services\EmailSend;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/event', name: 'event.')]
class EventController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/events', name: 'events', methods: ['GET'])]
    public function events(Request $request): JsonResponse
    {
        $eventResults = $this->em->getRepository(Event::class)->search(
            $request->get('page', 1),
            $request->get('limit', 25),
            $request->get('date_event_start'),
            $request->get('date_event_end'),
            $request->get('category'),
            $request->get('language'),
            $request->get('search')
        );

        /** @var UserClub $userClub */
        $userClub = $this->getUser();

        $events = [];
        /** @var Event $event */
        foreach ($eventResults['events'] as $event) {
            $events[]['event'] = $event;

            if ($userClub) {
                $events[]['inscription'] = $this->em->getRepository(Inscription::class)->findByUserAndEvent($userClub, $event);
            }
        }

        return $this->json($events);
    }

    #[Route('/event', name: 'event', methods: ['GET'])]
    public function event(Request $request): JsonResponse
    {
        $data = [];
        $status = 200;

        $event = $this->em->getRepository(Event::class)->find($request->get('id'));

        if ($event) {
            /** @var UserClub $userClub */
            $userClub = $this->getUser();

            $data['event'] = $event;
            $data['inscription'] = $this->em->getRepository(Inscription::class)->findByUserAndEvent($userClub, $event);
        } else {
            $data['message'] = 'ntevent.event.noExist';
            $status = 401;
        }

        return $this->json($data, $status);
    }

    /*
     * Enregistre si l'utilisateur se confirme ou se désiste de l'événement
     */
    #[Route('/event/{eventId}/event-inscription', name: 'eventInscription', methods: ['POST'])]
    public function postEventInscription(EmailSend $emailSend, $eventId): JsonResponse
    {
        $data = [];

        /** @var UserClub $userClub */
        $userClub = $this->getUser();

        $event = $this->em->getRepository(Event::class)->find($eventId);

        if ($event) {
            $inscription = $this->em->getRepository(Inscription::class)->addInscription($userClub, $event);

            if ($inscription) {
                $emailSend->getUserEventRegistration($userClub, $event);

                return $this->json($data);
            } else {
                return $this->json(['message' => 'ntevent.error.inscription'], 401);
            }
        }

        return $this->json(['message' => 'ntevent.event.noExist'], 401);
    }

    /*
     * //old @Route("/{id}/event-etat", methods={"PUT"})
     * Enregistre si l'utilisateur se confirme ou se désiste de l'événement
     */
    #[Route('/event/{eventId}/confirm/{statusConfirm}', name: 'eventEtat', methods: ['PUT'])]
    public function putEventEtat(Request $request, $id, $statusConfirm): JsonResponse
    {
        $data = [];
        $status = 200;

        /** @var UserClub $userClub */
        $userClub = $this->getUser();
        $event = $this->em->getRepository(Event::class)->find($request->get('eventId'));

        //$em->getRepository('NicotecEventBundle:Inscription')->addInscription($userClub, $event, $etat);

        return $this->json($data, $status);

        //$clubbing = $this->getClubbing();
        //
        //if ($request->get('etat') == 1) {
        //    $clubbing->setStatutConfConfirme($id);
        //} elseif ($request->get('etat') == 2) {
        //    $clubbing->setStatutConfDesiste($id);
        //}
        //
        //$view = $this->view([
        //    'success' => true,
        //], 200);
        //
        //return $this->handleView($view);
    }
}
