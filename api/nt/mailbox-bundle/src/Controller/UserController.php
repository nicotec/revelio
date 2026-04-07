<?php

namespace Nicotec\MailboxBundle\Controller;

use Nicotec\MailboxBundle\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntmb-users/mb', name: 'users_')]
class UserController extends AbstractController
{
    #[Route('/user', name: 'user', methods: ['GET'])]
    public function user(UserRepository $userRepository): JsonResponse
    {
        return $this->json($userRepository->getUserMailbox());
    }

}
