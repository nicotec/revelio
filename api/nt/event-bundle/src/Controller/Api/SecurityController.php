<?php

namespace Nicotec\EventBundle\Controller\Api;

use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Services\EmailSend;
use Nicotec\EventBundle\Services\Recaptcha;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class SecurityController extends AbstractController
{
    //#[Route('/login', name: 'login', methods: ['POST'])]
    //public function login(Request $request): JsonResponse
    //{
    //    $em = $this->getDoctrine()->getManager();
    //    $user = $em->getRepository('NicotecEventBundle:UserClub')->createToken($request->get('username'), $request->get('password'));
    //
    //    if ($user) {
    //        //@todo
    //        //$this->logUserClubService->add('101');
    //
    //        return $this->json([
    //            'user' => $user,
    //        ]);
    //    }
    //
    //    return $this->json([
    //        'error' => 'identification error',
    //        'user' => $user,
    //    ], 401);
    //}

    #[Route('/slug-valid', name: 'slugValid', methods: ['GET'])]
    public function getSlugValid(Request $request): JsonResponse
    {
        $slug = $request->get('slug');
        $data = [];
        $userClub = $this->em->getRepository(UserClub::class)->find([
            'passwordReminderCode' => $slug,
        ]);

        if (!$userClub) {
            $data['error'] = "ntevent.error.user.notExist";
        } elseif (!$userClub->isPasswordReminderValid($request->get('slug'))) {
            $data['error'] = 'ntevent.error.user.datePasswordReminder'; //"Le lien est expiré, veuillez recommencer"
        }

        return $this->json($data);
    }

    #[Route('/password-reminder', name: 'passwordReminder', methods: ['POST'])]
    public function postPasswordReminder(Request $request, EmailSend $emailSend, Recaptcha $recaptcha): JsonResponse
    {
        $data = [];
        $status = 200;
        $error = null;

        if ($recaptcha->isValid()) {
            $error = 'ntevent.error.recaptcha';
        }

        /** @var UserClub $user */
        $userClub = $this->em->getRepository(UserClub::class)
            ->findOneBy(['email' => trim($request->get('email'))]);

        if ($userClub) {
            $error = 'ntevent.error.user.notExist';
        }

        if ($userClub->getIsActive()) {
            $error = 'ntevent.error.user.notActive';
        }

        $emailSend->getUserPasswordReminder($user);

        return $this->json($data, $status);

        //$clubbing = $this->getClubbing();
        //$error = false;
        //$statutCode = 200;
        //
        ////@todo REMPLACER LA SUITE PAR $clubbing->sendPasswordReminder(); voir namespace Club\SaintgobainBundle\Controller->passReminderAction
        //$user = $clubbing->getUserByRestriction(['email' => trim($request->get('email'))]);
        //
        //if (!$user) {
        //    $error = "L 'actionnaire n'existe pas"; //possible de remplacer par true car il existe qu'une seul erreur
        //    $statutCode = 400;
        //} elseif (!$this->get('recaptcha')->isValid($request->get('recaptcha'))) {
        //    $error = "Captcha incorrect - " . $request->get('recaptcha');
        //    $statutCode = 400;
        //} else {
        //    $this->getClubEmail()->sendClubPasswordRappel($user, $request->get('urlReminder'));
        //}
        //
        //$view = $this->view([
        //    'error' => $error,
        //], $statutCode);
        //
        //return $this->handleView($view);
    }


    #[Route('/password-change', name: 'passwordChange', methods: ['POST'])]
    public function postPasswordChange(Request $request, UserPasswordHasherInterface $passwordHasher, EmailSend $emailSend, Recaptcha $recaptcha): JsonResponse
    {
        $data = [];
        $status = 200;
        $userClub = $this->em->getRepository(UserClub::class)->find([
            'passwordReminderCode' => $request->get('slug'),
        ]);

        if (!$userClub) {
            $data['error'] = "ntevent.error.notExist";
        } elseif (!$userClub->isPasswordReminderValid($request->get('slug'))) {
            $data['error'] = 'ntevent.error.datePasswordReminder'; //"Le lien est expiré, veuillez recommencer"
        } else {
            if ($request->get('password') !== $request->get('password2')) {
                //$error = "Mot de passe non identique";
                $error = "ntevent.error.password.equal";
                $status = 400;
            } elseif (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$#', $request->get('password'))) {
                //$error = "Votre mot de passe doit comporter au minimum 8 caractères, 1 lettre, 1 chiffre, 1 majuscule";
                $error = "ntevent.error.password.format";
                $status = 400;
            } else {
                $userClub->setPassword($passwordHasher->hashPassword(
                    $userClub,
                    $request->get('password')
                ));

                $userClub->setPasswordPlain($request->get('password'));

                $this->em->flush();
            }
        }

        return $this->json($data, $status);


        //$clubbing = $this->getClubbing();
        //$error = false;
        //$statutCode = 200;
        //
        //$user = $clubbing->getUserByRestriction([
        //    'pwCode' => $request->get('slug'),
        //]);
        //
        //if ($user) {
        //    if ($request->get('password') !== $request->get('password2')) {
        //        //$error = "Mot de passe non identique";
        //        $error = "error.equal";
        //        $statutCode = 400;
        //    } elseif (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$#', $request->get('password'))) {
        //        //$error = "Votre mot de passe doit comporter au minimum 8 caractères, 1 lettre, 1 chiffre, 1 majuscule";
        //        $error = "error.format";
        //        $statutCode = 400;
        //    } else {
        //        $encoder = $this->get('security.password_encoder');
        //        $password = $encoder->encodePassword($user, $request->get('password'));
        //        $user->setPassword($password);
        //
        //        //@effacer la sauvegarde en clair
        //        $user->setClubPassword($request->get('password'));
        //
        //        $clubbing->getObjectManager()->flush();
        //    }
        //} else {
        //    //$error = "L'email n'existe pas";
        //    $error = "error.user";
        //    $statutCode = 400;
        //}
        //
        //$view = $this->view([
        //    'error' => $error,
        //], $statutCode);
        //
        //return $this->handleView($view);
    }
}
