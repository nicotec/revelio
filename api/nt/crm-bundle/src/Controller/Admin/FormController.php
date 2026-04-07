<?php

namespace Nicotec\CrmBundle\Controller\Admin;

use Nicotec\CrmBundle\Repository\FormConfRepository;
use Nicotec\CrmBundle\Repository\SearchMemoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-admin/form', name: 'admin_form_')]
class FormController extends AbstractController
{
    /**
     * Liste des champs du formulaire
     */
    #[Route('/list', name: 'list')]
    public function list(FormConfRepository $formConfRepository): JsonResponse
    {
        return $this->json([
            'data' => $formConfRepository->findAll()
        ]);
    }

    /**
     * Liste des recherches avancées enregistrées
     */
    #[Route('/search-save/{entityName}', name: 'searchSave')]
    public function searchSave(string $entityName, SearchMemoryRepository $searchMemoryRepository): JsonResponse
    {
        return $this->json([
            'data' => $searchMemoryRepository->findBy([
                'user' => $this->getUser(),
                'entityName' => $entityName
            ], [
                'updated' => 'desc'
            ])
        ]);
    }
}
