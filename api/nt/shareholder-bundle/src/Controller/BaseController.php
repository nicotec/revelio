<?php

namespace Nicotec\ShareholderBundle\Controller;

use Nicotec\CrmBundle\Services\GenerateEntityCrud;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntsh-base', name: 'base_')]
class BaseController extends AbstractController
{
    #[Route('/list', name: 'list', methods: ['GET'])]
    public function list(GenerateEntityCrud $generateEntityCrud, ?string $routePrefix): JsonResponse
    {
        $data = $generateEntityCrud->getListMenu('ntsh', 'Nicotec\ShareholderBundle', 'ntsh-');

        return $this->json($data);
    }
}
