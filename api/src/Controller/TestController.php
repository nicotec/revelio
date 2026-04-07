<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/test', name: 'test_')]
class TestController extends AbstractController
{
    #[Route('/one', name: 'one')]
    public function index(): Response
    {
        return $this->json([
            'message' => 'Hello World!',
            'status' => 'success'
        ]);
    }
}