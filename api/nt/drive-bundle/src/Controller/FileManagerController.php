<?php

namespace Nicotec\DriveBundle\Controller;

use Nicotec\DriveBundle\Finder\FinderDrive;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/fm', name: 'fm.')]
class FileManagerController extends AbstractController
{
    #[Route('/drive', name: 'drive', methods: ['POST'])]
    public function drive(FinderDrive $finderDrive, Request $request): JsonResponse
    {
        $path = $request->get('path');

        return $this->json([
            'breadcrumbs' => $finderDrive->breadcrumbs($path),
            'directories' => $finderDrive->directories($path),
            'files'       => $finderDrive->files($path),
            'isResult'    => $finderDrive->isResult(),
        ]);
    }

    #[Route('/recent', name: 'recent', methods: ['POST'])]
    public function recent(FinderDrive $finderDrive): JsonResponse
    {
        return $this->json([
            'files'    => $finderDrive->recentFiles(),
            'isResult' => $finderDrive->isResult(),
        ]);
    }

    #[Route('/storage', name: 'storage', methods: ['POST'])]
    public function storage(FinderDrive $finderDrive): JsonResponse
    {
        return $this->json($finderDrive->storage());
    }

    #[Route('/search', name: 'search', methods: ['POST'])]
    public function search(FinderDrive $finderDrive, Request $request): JsonResponse
    {
        $q = $request->get('q');

        return $this->json([
            'directories' => (strlen($q) >= 3) ? $finderDrive->directories('', 0, $q) : [],
            'files'       => (strlen($q) >= 3) ? $finderDrive->files('', 0, $q) : [],
            'isResult'    => $finderDrive->isResult(),
        ]);
    }
}
