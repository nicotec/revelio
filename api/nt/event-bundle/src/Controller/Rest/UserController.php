<?php

namespace Nicotec\EventBundle\Controller\Rest;

use App\Controller\Club\Traits\ClubControllerTrait;

//use AppBundle\Club\Form\ClubActionnaireType;
//use AppBundle\Club\Form\ClubCustomForm;
//use AppBundle\Club\Util\CrypterSsl;
//use AppBundle\Controller\Club\Api\ClubController;
//use Bo\AdminBundle\Entity\HistoDoc;
//use Bo\AdminBundle\Model\Actionnaire;
//use Bo\MailerBundle\Entity\Campagne;
//use Bo\MailerBundle\Entity\Destinataire;
//use Bo\MailerBundle\Entity\Domaine;
//use Doctrine\Persistence\ManagerRegistry;
//use FOS\RestBundle\Controller\AbstractFOSRestController;
//use FOS\RestBundle\Controller\Annotations\View;
//use JMS\Serializer\SerializationContext;
//use Nelmio\ApiDocBundle\Annotation\Security;
//use Swagger\Annotations as SWG;
//use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

//use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * @deprecated
 * @Route("/api/club/{_locale}/admin")
 * -SWG\Tag(name="CLUB")
 * -Security(name="Bearer")
 * -SWG\Parameter(name="_locale", in="query", type="string", description="language")
 * -SWG\Parameter(name="access_token", in="body", type="string", required=true)
 */
class UserController /*extends AbstractFOSRestController*/
{
//    use ClubControllerTrait;
//
//    /**
//     * @Route("/login", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "login"
//     * )
//     */
//    public function login()
//    {
//        $this->getClubUserLog()->add('101');
//
//        $view = $this->view(['success' => true], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/logout", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "logout"
//     * )
//     */
//    public function logout()
//    {
//        $this->getClubUserLog()->add('102');
//
//        $view = $this->view(['success' => true], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/{id}/event-etat", methods={"PUT"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Enregistre si l'utilisateur se confirme ou se désiste de l'événement",
//     * )
//     * -SWG\Parameter(name="id", in="body", -SWG\Schema(type="integer"), required=true, description="id de l'abonnement à l'événement")
//     * -SWG\Parameter(name="etat", in="body", -SWG\Schema(type="integer"), required=true, description="CONFIRMER (1) ou  DESISTER (2)")
//     */
//    public function putEventEtat(Request $request, $id)
//    {
//        $clubbing = $this->getClubbing();
//
//        if ($request->get('etat') == 1) {
//            $clubbing->setStatutConfConfirme($id);
//        } elseif ($request->get('etat') == 2) {
//            $clubbing->setStatutConfDesiste($id);
//        }
//
//        $view = $this->view([
//            'success' => true,
//        ], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/user", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Récupérer les informations du profil utilisateur si besoin",
//     * )
//     */
//    public function user()
//    {
//        $clubbing = $this->getClubbing();
//        $serializer = $this->get('jms_serializer');
//
//        $actionnaireArray = $serializer->toArray($clubbing->getUser(), SerializationContext::create()
//            ->setSerializeNull(true)
//            ->setGroups(['g1']));
//
//        $view = $this->view($actionnaireArray, 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/user-langue", methods={"POST"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Changer la langue de l'utilisateur",
//     * )
//     * -SWG\Parameter(name="language", in="body", -SWG\Schema(type="string"), required=true, description="changement de langue de l'utilisateur pour ces prochaines visites")
//     */
//    public function postUserLangue(Request $request)
//    {
//        $clubbing = $this->getClubbing();
//        $isChangeLanguage = $clubbing->setUserLanguage($request->get('language'));
//
//        if ($isChangeLanguage) {
//            $clubbing->getObjectManager()->flush();
//            $view = $this->view(['error' => false], 200);
//        } else {
//            $view = $this->view(['error' => 'langue de l utilisateur non enregistré'], 400);
//        }
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/user-form-html-edit", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "TEST - (HTML / EDIT) - Formulaire html exemple d'édition d'un utilisateur",
//     * )
//     * -View(
//     *   template="NicotecEventBundle:Club\Rest:editUser.html.twig",
//     *   templateVar="form"
//     * )
//     */
//    public function userFormHtmlEdit()
//    {
//        $aft = $this->get('club.actionnaire.type');
//
//        $ccf = new ClubCustomForm($aft);
//        $ccf->adds();
//
//        $form = $this->createForm(ClubActionnaireType::class, $this->getUser(), [
//            'action' => $this->generateUrl('apiclub_put_user', [
//                'access_token' => ClubController::ACCESS_TOKEN,
//            ], UrlGeneratorInterface::ABSOLUTE_URL),
//            'method' => 'put',
//            'csrf_protection' => false,
//        ]);
//
//        return [
//            'form' => $form->createView(),
//        ];
//    }
//
//    /**
//     * @Route("/user", name="apiclub_put_user", methods={"PUT"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Enregistre le formulaire de modification de l'utilisateur",
//     * )
//     * -SWG\Parameter(name="form", in="body", -SWG\Schema(type="array", -SWG\Items()), required=true, description="tableau des informations du formulaire")
//     */
//    public function putUser()
//    {
//        /** @var ClubActionnaireType $aft */
//        $aft = $this->get('club.actionnaire.type');
//
//        $ccf = new ClubCustomForm($aft);
//        $ccf->adds();
//
//        $form = $this->createForm(get_class($aft), $this->getUser(), [
//            'method' => 'put',
//            'csrf_protection' => false,
//            "allow_extra_fields" => true,
//        ]);
//
//        $isResult = $aft->process($form);
//        $statusCode = $isResult ? 200 : 400;
//
//        $view = $this->view([
//            'errors' => $form->getErrors(),
//            'statusCode' => $statusCode,
//        ], $statusCode);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/user-events", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Liste des inscriptions de l'utilisateur aux événements",
//     * )
//     */
//    public function userEvents()
//    {
//        $serializer = $this->get('jms_serializer');
//        $clubbing = $this->getClubbing();
//
//        $userEventsToArray = $serializer->toArray($clubbing->getUserEvents(), SerializationContext::create()
//            ->setSerializeNull(true)
//            ->setGroups(['g2']));
//
//        $view = $this->view($userEventsToArray, 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/user-password-change", methods={"POST"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Changement du mot de passe pour un utilisateur identifié",
//     * )
//     * -SWG\Parameter(name="passwordOld", in="body", -SWG\Schema(type="string"), required=true, description="ancien password de l'utilisateur")
//     * -SWG\Parameter(name="password", in="body", -SWG\Schema(type="string"), required=true, description="password de l'utilisateur")
//     * -SWG\Parameter(name="password2", in="body", -SWG\Schema(type="string"), required=true, description="password répété de l'utilisateur")
//     */
//    public function postUserPasswordChange(Request $request)
//    {
//        $clubbing = $this->getClubbing();
//        $error = false;
//        $statutCode = 200;
//        /** @var Actionnaire $user */
//        $user = $this->getUser();
//
//        if ($request->get('password') !== $request->get('password2')) {
//            $error = "Mot de passe non identique";
//            $statutCode = 202;
//        } elseif (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$#', $request->get('password'))) {
//            $error = "Votre mot de passe doit comporter au minimum 8 caractères, 1 lettre, 1 chiffre, 1 majuscule";
//            $statutCode = 202;
//        } else {
//            $encoder = $this->get('security.password_encoder');
//            $password = $encoder->encodePassword($user, $request->get('password'));
//            $user->setPassword($password);
//
//            //@efface la sauvegarde en clair
//            $user->setClubPassword($request->get('password'));
//
//            $clubbing->getObjectManager()->flush();
//        }
//
//        $view = $this->view([
//            'error' => $error,
//        ], $statutCode);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/{id}/event-inscription", methods={"POST"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Inscription de l'utilisateur à un événement",
//     * )
//     * -SWG\Parameter(name="id", in="body", -SWG\Schema(type="integer"), required=true, description="id de l'événement")
//     * -SWG\Parameter(name="accompagnants", in="body", -SWG\Schema(type="string"), required=true, description="Tous les nom/prénom de l'accompagnant espacés d'un point virgule")
//     */
//    public function postEventInscription(Request $request, $id)
//    {
//        $response = $this->getClubbing()->saveUserInscription($id, $this->getUser(), $request->get('accompagnants'));
//
//        $view = $this->view([
//            'success' => $response,
//        ], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/abonnements", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "liste des abonnements, la traduction est directement dans la bonne langue de l'utilisateur",
//     * )
//     */
//    public function abonnements()
//    {
//        $aft = $this->get('club.actionnaire.type');
//        $aft->addSubscriptions();
//
//        $this->createForm(get_class($aft), $this->getUser());
//
//        $view = $this->view($aft->getArraySubscriptions(), 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/abonnements", methods={"PUT"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Enregistre les abonnements",
//     * )
//     * -SWG\Parameter(name="form", in="body", -SWG\Schema(type="array", -SWG\Items()), required=true, description="exemple [21 => false, 22 => true]")
//     */
//    public function putAbonnements()
//    {
//        $aft = $this->get('club.actionnaire.type');
//        $aft->addSubscriptions();
//
//        $form = $this->createForm(get_class($aft), $this->getUser(), [
//            'method' => 'put',
//            'csrf_protection' => false,
//        ]);
//
//        $aft->process($form);
//
//        $view = $this->view(['success' => true], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/documents", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "liste des fichiers de l'actionnaire",
//     * )
//     */
//    public function documents()
//    {
//        $documents = $this->getClubbing()->getUserDocuments();
//
//        $view = $this->view(['documents' => $documents], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/download", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "download des fichiers",
//     * )
//     * -SWG\Parameter(name="filename", in="query", type="string", required=true, description="filename")
//     */
//    public function download(Request $request)
//    {
//        $c = new CrypterSsl();
//        $c->ini('b112bce8522f8cba894e5b0814eefcb5026650db606d',
//            '636b781e15e4026778e6772ced66f05bfec86e96df8229c7c8ac92fd4ed6f446');
//
//        $dirDoc = $this->getClubbing()->getDirUser();
//
//        $link = $this->get('router')->generate('admin.downloader.force', [
//            'f' => $c->encrypt($dirDoc . '/' . $request->get('filename')),
//        ], UrlGeneratorInterface::ABSOLUTE_URL);
//
//        $view = $this->view(['link' => $link], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/documentrequestsubmit", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "envoie de document pour suez",
//     * )
//     */
//    public function documentrequestsubmit(Request $request)
//    {
//        $rr = function ($var) use ($request) {
//            return $request->query->get($var) == '1' ? 'oui' : 'non';
//        };
//
//        $this->getClubEmail()->sendClubCommandDoc($this->getUser(), [
//           'dr1'=> $rr('dr1'),
//           'dr2'=> $rr('dr2'),
//           'dr3'=> $rr('dr3'),
//           'dr4'=> $rr('dr4'),
//        ]);
//
//        $view = $this->view([
//            'send' => 'ok',
//        ], 200);
//
//        return $this->handleView($view);
//    }
}
