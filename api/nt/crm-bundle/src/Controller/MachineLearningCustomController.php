<?php

namespace Nicotec\CrmBundle\Controller;

use Nicotec\CrmBundle\Repository\MachineLearningRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-machine-learnings/custom', name: 'machineLearning_')]
class MachineLearningCustomController extends AbstractController
{
    #[Route('/list', name: 'list', methods: ['GET'])]
    public function list(Request $request, MachineLearningRepository $machineLearningRepository): JsonResponse
    {
        $results = $machineLearningRepository->findByOrder($this->getUser(), $request->get('slug'), $request->get('name'), $request->get('limit'));

        return $this->json($results);
    }

    #[Route('/edit', name: 'add', methods: ['PATCH'])]
    public function edit(Request $request, MachineLearningRepository $machineLearningRepository): JsonResponse
    {
        $params = $request->toArray();

        $machineLearningRepository->editBySlug($this->getUser(), $params['slug'], $params['name'], $params['elements']);

        return $this->json(['success' => true]);
    }
}
