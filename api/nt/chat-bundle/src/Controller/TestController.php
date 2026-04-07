<?php

namespace Nicotec\ChatBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/test', name: 'test.')]
class TestController extends AbstractController
{
    #[Route('/index', name: 'index', methods: ['POST'])]
    public function index(): JsonResponse
    {
        return $this->json([
        ]);
    }
}
