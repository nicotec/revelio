<?php

namespace Nicotec\EventBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\Email;
use Nicotec\EventBundle\Entity\EmailType;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Services\EmailSend;
use Nicotec\EventBundle\Util\EmailSend\Distribution;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntevent-emails', name: 'emails_')]
class EmailController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/languages-available/{emailType}/{languageInterface}', name: 'language_available', methods: ['GET'])]
    public function getLanguageAvailable(EmailType $emailType, string $languageInterface): JsonResponse
    {
        $languagesAvailable = $this->em->getRepository(EmailType::class)->getLanguagesAvailable($emailType, $languageInterface);

        return $this->json([
            'languagesAvailable' => $languagesAvailable,
        ]);
    }

    #[Route('/add-language/{emailType}/{language}', name: 'add_language', methods: ['GET'])]
    public function getAddLanguage(EmailType $emailType, string $language): JsonResponse
    {
        $email = $this->em->getRepository(Email::class)->addLanguage($emailType, $language);

        return $this->json($email);
    }

    #[Route('/email-type-by/{userClub}/{slug}', name: 'email_by_slug', methods: ['GET'])]
    public function getEmailTypeBy(UserClub $userClub, string $slug, EmailSend $emailSend): JsonResponse
    {
        if (false !== array_search($slug, EmailType::SLUGS)) {
            /** @var Distribution $distribution */
            $distribution = $emailSend->{$emailSend->getTransformSlug($slug)}($userClub);
            return $this->json($distribution->getEmail());
        }

        return $this->json([]);
    }
}
