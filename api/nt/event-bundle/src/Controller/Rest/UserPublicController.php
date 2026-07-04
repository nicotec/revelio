<?php

namespace Nicotec\EventBundle\Controller\Rest;

use App\Controller\Club\Traits\ClubControllerTrait;
use AppBundle\Club\Form\ClubCustomForm;
use Bo\AdminBundle\Entity\Actionnaire;
//use FOS\RestBundle\Controller\AbstractFOSRestController;
//use FOS\RestBundle\Controller\Annotations\View;
//use Swagger\Annotations as SWG;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Locales;

use Symfony\Component\Routing\Attribute\Route;

/**
 * @deprecated
 * @Route("/api/club/{_locale}")
 * -SWG\Tag(name="CLUB")
 * -SWG\Parameter(name="_locale", in="query", type="string", description="language")
 * -SWG\Parameter(name="access_token", in="body", type="string", required=true)
 */
class UserPublicController /*extends AbstractFOSRestController*/
{
//    use ClubControllerTrait;
//
//    /**
//     * @Route("/slug-valid", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Validation du slug du rappel de mot de passe",
//     * )
//     * -SWG\Parameter(name="slug", in="query", type="string", description="slug")
//     */
//    public function slugValidAction(Request $request)
//    {
//        $response = [];
//        $user = $this->getClubbing()->getUserByRestriction([
//            'pwCode' => $request->get('slug'),
//        ]);
//
//        if (!$user) {
//            $response['error'] = "L'utilisateur n'existe pas, veuillez recommencer";
//        } elseif (!$user->isPwValid($request->get('slug'))) {
//            $response['error'] = "Le lien est expiré, veuillez recommencer";
//        }
//
//        $view = $this->view($response, 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/password-reminder", methods={"POST"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Envoie le lien 'changement du mot de passe' par email",
//     * )
//     * -SWG\Parameter(name="url", in="body", -SWG\Schema(type="string"), required=true, description="url de redirection qui sera dans l'email et qui pointe sur le formulaire de changement de mot de passe ")
//     * -SWG\Parameter(name="email", in="body", -SWG\Schema(type="string"), required=true, description="email de l'utilisateur")
//     */
//    public function postPasswordReminderAction(Request $request)
//    {
//        $clubbing = $this->getClubbing();
//        $error = false;
//        $statutCode = 200;
//
//        //@todo REMPLACER LA SUITE PAR $clubbing->sendPasswordReminder(); voir namespace Club\SaintgobainBundle\Controller->passReminderAction
//        $user = $clubbing->getUserByRestriction(['email' => trim($request->get('email'))]);
//
//        if (!$user) {
//            $error = "L 'actionnaire n'existe pas"; //possible de remplacer par true car il existe qu'une seul erreur
//            $statutCode = 400;
//        } elseif (!$this->get('recaptcha')->isValid($request->get('recaptcha'))) {
//            $error = "Captcha incorrect - " . $request->get('recaptcha');
//            $statutCode = 400;
//        } else {
//            $this->getClubEmail()->sendClubPasswordRappel($user, $request->get('urlReminder'));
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
//     * @Route("/password-change", methods={"POST"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Changement du mot de passe reçu par email pour un utilisateur",
//     * )
//     * -SWG\Parameter(name="slug", in="body", -SWG\Schema(type="string"), required=true,  description="id crypté de l'utilisateur")
//     * -SWG\Parameter(name="password", in="body", -SWG\Schema(type="string"), required=true, description="password de l'utilisateur")
//     * -SWG\Parameter(name="password2", in="body", -SWG\Schema(type="string"), required=true, description="password répété de l'utilisateur")
//     */
//    public function postPasswordChangeAction(Request $request)
//    {
//        $clubbing = $this->getClubbing();
//        $error = false;
//        $statutCode = 200;
//
//        $user = $clubbing->getUserByRestriction([
//            'pwCode' => $request->get('slug'),
//        ]);
//
//        if ($user) {
//            if ($request->get('password') !== $request->get('password2')) {
//                //$error = "Mot de passe non identique";
//                $error = "error.equal";
//                $statutCode = 400;
//            } elseif (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$#', $request->get('password'))) {
//                //$error = "Votre mot de passe doit comporter au minimum 8 caractères, 1 lettre, 1 chiffre, 1 majuscule";
//                $error = "error.format";
//                $statutCode = 400;
//            } else {
//                $encoder = $this->get('security.password_encoder');
//                $password = $encoder->encodePassword($user, $request->get('password'));
//                $user->setPassword($password);
//
//                //@effacer la sauvegarde en clair
//                $user->setClubPassword($request->get('password'));
//
//                $clubbing->getObjectManager()->flush();
//            }
//        } else {
//            //$error = "L'email n'existe pas";
//            $error = "error.user";
//            $statutCode = 400;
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
//     * @Route("/user-form-html-new", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "TEST - (HTML / NEW) - Formulaire html exemple d'ajout d'un utilisateur",
//     * )
//     * -View(
//     *   template="NicotecEventBundle:Club\Rest:editUser.html.twig",
//     *   templateVar="form"
//     * )
//     */
//    public function userFormHtmlNewAction(Request $request)
//    {
//        $aft = $this->get('club.actionnaire.type');
//        $aft->addIsEmployee();
//        $aft->addCivility(['required' => true]);
//        $aft->addFirstname(['required' => true]);
//        $aft->addLastname(['required' => true]);
//        $aft->addEmail(['required' => true]);
//        $aft->addNbActionAdm(['required' => true]);
//        $aft->addNbActionPorteur(['required' => true]);
//        $aft->addAddress();
//        $aft->addAddress2();
//        $aft->addAddress3();
//        $aft->addAddress4();
//        $aft->addZipCode();
//        $aft->addCity(['required' => true]);
//        $aft->addCountry(['required' => true]);
//        $aft->addLanguage(['required' => true]);
//        $aft->addTelephone();
//        $aft->addSmartphone();
//        $aft->addDateBirth(['widget' => 'single_text']);
//
//        $form = $this->createForm(get_class($aft), new Actionnaire(), [
//            'action' => $this->generateUrl('apiclub_post_user', [], true),
//            'method' => 'post',
//            'csrf_protection' => false,
//            'block_name' => 'form',
//        ]);
//
//        return [
//            'form' => $form->createView(),
//
//        ];
//    }
//
//    /**
//     * @Route("/user-form", methods={"GET"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "TEST (JSON / NEW + EDIT) - Outil pour concevoir le formulaire d'edition des informations de l'utilisateur",
//     * )
//     */
//    public function userFormAction(Request $request)
//    {
//        $view = $this->view([
//            'meta' => [
//                'statutActionnaire' => $this->getClubbing()->getStatutActionnaire(),
//                'civilite' => $this->getClubbing()->getCivilities(),
//                'countries' => Countries::getNames(),
//                'languages' => Locales::getNames(),
//                'subscriptions' => $this->getClubbing()->getSubscriptions(),
//                'recaptchaKeyPublic' => $this->get('recaptcha')->getRecaptchaKeyPublic(),
//            ],
//            'form' => false,
//        ], 200);
//
//        return $this->handleView($view);
//    }
//
//    /**
//     * @Route("/user-form", name="apiclub_post_user", methods={"POST"})
//     * -SWG\Response(
//     *   response = 200,
//     *   description = "Enregistre le formulaire d'ajout d'un utilisateur",
//     * )
//     * -SWG\Parameter(name="form", in="body", -SWG\Schema(type="array", -SWG\Items()), required=true, description="tableau des informations du formulaire")
//     */
//    public function postUserFormAction()
//    {
//        $aft = $this->get('club.actionnaire.type');
//        $aft->addRecaptcha();
//
//        $ccf = new ClubCustomForm($aft);
//        $ccf->adds(true); //CUSTOM FORM CLIENT / loreal suez suezbe thermador !!!!!!!!!
//
//        $form = $this->createForm(get_class($aft), new Actionnaire(), [
//            'action' => $this->generateUrl('apiclub_post_user', [], true),
//            'method' => 'post',
//            'csrf_protection' => false,
//            'block_name' => 'form',
//            'is_active_error_dedupe' => true,
//            "allow_extra_fields" => true,
//        ]);
//
//        $isResult = $aft->process($form);
//        if ($form->isValid()) {
//            $this->getClubEmail()->sendClubInscriptionOnline($form->getData());
//        }
//
//        $statusCode = $isResult ? 200 : 400;
//
//        $view = $this->view([
//            'errors' => $form->getErrors(),
//        ], $statusCode);
//
//        return $this->handleView($view);
//    }
}
