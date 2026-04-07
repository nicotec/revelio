<?php

namespace Nicotec\EventBundle\Controller\Rest;

use App\Controller\Club\Traits\ClubControllerTrait;
use Bo\AdminBundle\Model\EventDate;
//use FOS\RestBundle\Controller\AbstractFOSRestController;
//use JMS\Serializer\SerializationContext;
//use Swagger\Annotations as SWG;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @deprecated
 * @Route("/api/club/{_locale}")
 * -SWG\Tag(name="CLUB")
 * -SWG\Parameter(name="_locale", in="query", type="string", description="language")
 * -SWG\Parameter(name="access_token", in="body", type="string", required=true)
 */
class EventController /*extends AbstractFOSRestController*/
{
//    use ClubControllerTrait;
//
//    /**
//     * @Route("/events", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Liste des evenements (+ infos utilisateur si identifié)"
//     * )
//     * -SWG\Parameter(name="page", in="query", type="integer", default="1", description="numéro de page")
//     * -SWG\Parameter(name="limit", in="query", type="integer", default="25", description="nombre de résultat par page")
//     * -SWG\Parameter(name="published_before", in="query", type="string", description="date inférieur")
//     * -SWG\Parameter(name="published_after", in="query", type="string", description="date supérieur (pour les intervals: published_before + published_after)")
//     * -SWG\Parameter(name="categorie", in="query", type="integer", description="filtre par categorie")
//     * -SWG\Parameter(name="region_code1", in="query", type="integer", description="filtre par region 13")
//     * -SWG\Parameter(name="region_code2", in="query", type="integer", description="filtre par region 22")
//     * -SWG\Parameter(name="country", in="query", type="string", description="filtre par pays")
//     * -SWG\Parameter(name="txt", in="query", type="string", description="filtre par texte")
//     */
//    public function events(Request $request)
//    {
//        /** @var EventDate $eventDate */
//        $clubbing = $this->getClubbing();
//        $actionnaire = $clubbing->getUser();
//
//        $eventDateResults = $clubbing->getEventDateResults(
//            $request->get('page', 1),
//            $request->get('limit', 25),
//            $request->get('published_before'),
//            $request->get('published_after'),
//            $request->get('region_code1'),
//            $request->get('region_code2'),
//            $request->get('categorie'),
//            $request->get('country'),
//            $request->get('txt')
//        );
//        $eventDates = $eventDateResults['eventDates'];
//        $nbResults = $eventDateResults['nbResults'];
//
//        $serializer = $this->get('jms_serializer');
//
//        $data = $serializer->toArray($eventDates, SerializationContext::create()
//            ->setSerializeNull(true)
//            ->setGroups(['g1'])
//        );
//
//        foreach ($eventDates as $key => $eventDate) {
//            $data[$key]['image'] = $clubbing->getUrlImage($eventDate->getImage());
//
//            if ($actionnaire) {
//                $data[$key]['user_inscription'] = [];
//                $redi = $clubbing->getUserInscriptionByEventDateId($eventDate->getId());
//
//                if ($redi) {
//                    $data[$key]['user_inscription'] = $serializer->toArray($redi, SerializationContext::create()
//                        ->setSerializeNull(true)
//                        ->setGroups(['g1'])
//                    );
//                    $data[$key]['user_inscription']['is_preinscription'] = true;
//                    $data[$key]['user_inscription']['is_already_register_on_event'] = true;
//                } else {
//                    $data[$key]['user_inscription']['is_preinscription'] = false;
//                    $data[$key]['user_inscription']['is_already_register_on_event'] = $clubbing->isAlreadyRegisterOnEvent($eventDate->getId());
//                }
//            }
//        }
//
//        $view = $this->view([
//            'meta' => [
//                'nbResults'  => $nbResults,
//                'limit'      => $request->get('limit', 25),
//                'page'       => $request->get('page', 1),
////                'regions22'  => RegionFr::getRegions22(),
////                'regions13'  => RegionFr::getRegions13(),
//                'categories' => $serializer->toArray($clubbing->getCatEvents()),
//            ],
//            'data' => $data,
//        ], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/{id}/event", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Afficher un evenement (+ infos utilisateur si identifié)"
//     * )
//     * -SWG\Parameter(name="id", in="query", type="integer", required=true, description="id")
//     */
//    public function event($id)
//    {
//        $clubbing = $this->getClubbing();
//        $eventDate = $clubbing->getEventDateById($id);
//
//        if (!$eventDate) {
//            $view = $this->view(null, 400);
//        } else {
//            $serializer = $this->get('jms_serializer');
//
//            $eventDateToArray = $serializer->toArray($eventDate, SerializationContext::create()
//                ->setSerializeNull(true)
//                ->setGroups(['g1'])
//            );
//
//            $eventDateToArray['image'] = $clubbing->getUrlImage($eventDate->getImage());
//
//            $eventDateToArray['user_inscription'] = [];
//            if ($clubbing->getUser()) {
//                $redi = $clubbing->getUserInscriptionByEventDateId($id);
//
//                if ($redi) {
//                    $eventDateToArray['user_inscription'] = $serializer->toArray($redi, SerializationContext::create()
//                        ->setSerializeNull(true)
//                        ->setGroups(['g1'])
//                    );
//                    $eventDateToArray['user_inscription']['is_preinscription'] = true;
//                    $eventDateToArray['user_inscription']['is_already_register_on_event'] = true;
//                } else {
//                    $eventDateToArray['user_inscription']['is_preinscription'] = false;
//                    $eventDateToArray['user_inscription']['is_already_register_on_event'] = $clubbing->isAlreadyRegisterOnEvent($eventDate->getId());
//                }
//            }
//
//            $view = $this->view($eventDateToArray, 200);
//        }
//
//        return $this->handleView($view);
//    }
}
