<?php

namespace Nicotec\MailboxBundle\Controller;

use Nicotec\MailboxBundle\Services\Directory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntmb-directory', name: 'directory_')]
class DirectoryController extends AbstractController
{
    #[Route('/url-relative', name: 'url_relative', methods: ['GET'])]
    public function getUrlRelative(Directory $directory): JsonResponse
    {
        return $this->json(['url' => $directory->getUrlRelative()]);
    }
}
