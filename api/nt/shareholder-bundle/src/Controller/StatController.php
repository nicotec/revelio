<?php

namespace Nicotec\ShareholderBundle\Controller;

use Nicotec\CrmBundle\Services\GenerateEntityCrud;
use Nicotec\ShareholderBundle\Repository\AnalystRepository;
use Nicotec\ShareholderBundle\Repository\InvestorRepository;
use Nicotec\ShareholderBundle\Repository\JournalistRepository;
use Nicotec\ShareholderBundle\Repository\ManagementRepository;
use Nicotec\ShareholderBundle\Repository\ShareholderRepository;
use Nicotec\ShareholderBundle\Repository\TpiRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntsh-stat', name: 'stat_')]
class StatController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard', methods: ['GET'])]
    public function dashboard(
        GenerateEntityCrud    $generateEntityCrud,
        AnalystRepository     $analystRepository,
        InvestorRepository    $investorRepository,
        JournalistRepository  $journalistRepository,
        ManagementRepository  $managementRepository,
        ShareholderRepository $shareholderRepository,
        TpiRepository         $tpiRepository,
    ): JsonResponse
    {
        $data = $generateEntityCrud->getListMenu('ntsh', 'Nicotec\ShareholderBundle', 'ntsh-');
        $api = '/api/';

//        $data['ntsh'][]

//        die(base64_decode( 'Tmljb3RlY1xTaGFyZWhvbGRlckJ1bmRsZVxFbnRpdHlcQW5hbHlzdA'));
        return $this->json(
            [
                'data' => $data,
                'entities' => [
                    [
                        'name' => 'analyst',
                        'count' => $analystRepository->count([]),
//                        'rm' => 'ntsh-analysts'
                    ],
                    [
                        'name' => 'investor',
                        'count' => $investorRepository->count([]),
//                        'rm' => 'ntsh-investors'
                    ],
                    [
                        'name' => 'journalist',
                        'count' => $journalistRepository->count([]),
//                        'rm' => 'ntsh-journalists'
                    ],
                    [
                        'name' => 'management',
                        'count' => $managementRepository->count([]),
//                        'rm' => 'ntsh-managements'
                    ],
                    [
                        'name' => 'shareholder',
                        'count' => $shareholderRepository->count([]),
//                        'rm' => 'ntsh-shareholders'
                    ],
                    [
                        'name' => 'tpi',
                        'count' => $tpiRepository->count([]),
//                        'rm' => 'ntsh-tpis'
                    ],
                ]
            ]
        );
    }
}
