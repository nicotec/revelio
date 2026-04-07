<?php

namespace Nicotec\EventBundle\Controller\Api;

use Nicotec\EventBundle\Services\Recaptcha;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Locales;
use Symfony\Component\Routing\Annotation\Route;

class UserController extends AbstractController
{
    #[Route('/user-form', name: 'userForm', methods: ['GET'])]
    public function getUserForm(Recaptcha $recaptcha): JsonResponse
    {
        $data = [
            'meta' => [
                //'statutActionnaire' => $this->getClubbing()->getStatutActionnaire(),
                //'civilite' => $this->getClubbing()->getCivilities(),
                'countries' => Countries::getNames(),
                'languages' => Locales::getNames(),
                //'subscriptions' => $this->getClubbing()->getSubscriptions(),
                'recaptchaKeyPublic' => $recaptcha->getRecaptchaKeyPublic(),
            ],
        ];


        //$view = $this->view([
        //    'meta' => [
        //        'statutActionnaire' => $this->getClubbing()->getStatutActionnaire(),
        //        'civilite' => $this->getClubbing()->getCivilities(),
        //        'countries' => Countries::getNames(),
        //        'languages' => Locales::getNames(),
        //        'subscriptions' => $this->getClubbing()->getSubscriptions(),
        //        'recaptchaKeyPublic' => $this->get('recaptcha')->getRecaptchaKeyPublic(),
        //    ],
        //    'form' => false,
        //], 200);

        return $this->json($data);

    }
}
