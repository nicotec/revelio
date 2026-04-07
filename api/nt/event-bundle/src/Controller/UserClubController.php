<?php

namespace Nicotec\EventBundle\Controller;

use Nicotec\EventBundle\Entity\EmailType;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Repository\UserClubRepository;
use Nicotec\EventBundle\Services\EmailSend;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntevent-user-club', name: 'user_club_')]
class UserClubController extends AbstractController
{
    #[Route('/register-by-month', name: 'register_by_month')]
    public function getRegisterByMonth(UserClubRepository $userClubRepository): JsonResponse
    {
        return $this->json($userClubRepository->getRegisterByMonth());
    }

    #[Route('/email-type-send/{emailType}/{userClub}', name: 'email_type', methods: ['GET'])]
    public function getEmailTypeSend(EmailSend $emailSend, UserClub $userClub, string $emailType): JsonResponse
    {
        match ($emailType) {
            EmailType::user_password_reminder => $emailSend->getUserPasswordReminder($userClub)->send(),
            EmailType::user_justificatory => $emailSend->getUserJustificatory($userClub)->send(),
            EmailType::user_account_deactivated => $emailSend->getUserAccountDeactivated($userClub)->send(),
            EmailType::user_account_delete => $emailSend->getUserAccountDelete($userClub)->send(),
        };

        return $this->json(['success' => true]);
    }
}
