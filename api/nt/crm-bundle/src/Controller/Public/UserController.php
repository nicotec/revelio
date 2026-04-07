<?php

namespace Nicotec\CrmBundle\Controller\Public;

use Nicotec\CrmBundle\Services\User\UserSecurityHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-public/users', name: 'public_user_')]
class UserController extends AbstractController
{
    public function __construct(private UserSecurityHandler $userSecurity)
    {
    }

    #[Route('/send-forget-password', name: 'sendForgetPassword', methods: ['POST'])]
    public function sendForgetPassword(Request $request): JsonResponse
    {
        $result = $this->userSecurity->sendForgetPassword($request->get('email'), $request->get('uri'));

        return $this->json([
            'success' => $result,
            'message' => $this->userSecurity->getMessage(),
            'url' => $this->userSecurity->getUrl(),
            'report' => $this->userSecurity->getReport(),
        ]);
    }

    #[Route('/valid-forget-password/{slug}', name: 'validForgetPassword', methods: ['GET'])]
    public function validForgetPassword(Request $request): JsonResponse
    {
        $result = $this->userSecurity->isValidSlugForgetPassword($request->get('slug'));

        return $this->json([
            'success' => $result,
            'email' => $this->userSecurity->getEmail(),
        ]);
    }

    #[Route('/submit-forget-password', name: 'submitForgetPassword', methods: ['POST'])]
    public function submitForgetPassword(Request $request): JsonResponse
    {
        $result = $this->userSecurity->submitFormSlugForgetPassword($request->get('slug'), $request->get('password'));

        return $this->json([
            'success' => $result,
            'message' => $this->userSecurity->getMessage(),
        ]);
    }

    #[Route('/send-double-authenticate/{email}', name: 'sendDoubleAuthenticate', methods: ['GET'])]
    public function sendDoubleAuthenticate(Request $request): JsonResponse
    {
        return $this->json([
            'success' => $this->userSecurity->sendDoubleAuthentication($request->get('email'))
        ]);
    }

    #[Route('/valid-double-authenticate/{slugDoubleAuthenticate}', name: 'validDoubleAuthenticate', methods: ['GET'])]
    public function validDoubleAuthenticate(Request $request): JsonResponse
    {
        return $this->json([
            'success' => $this->userSecurity->isValidSlugDoubleAuthentication($request->get('slugDoubleAuthenticate'))
        ]);
    }
}
