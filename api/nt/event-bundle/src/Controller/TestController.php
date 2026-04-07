<?php

namespace Nicotec\EventBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Services\EmailSend;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntevent-tests', name: 'test_')]
class TestController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/public/test/send', name: 'send', methods: ['GET'])]
    public function send(EmailSend $emailSend): Response
    {
        $userClub = $this->em->getRepository(UserClub::class)->findOneBy(['email' => 'sequoia14@orange.fr']);

        $template = $emailSend->getUserPasswordReminder($userClub);

        return new Response($template->getEmail()->getHtmlTemplate());
    }

}
