<?php

namespace Nicotec\CrmBundle\Controller\Public;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Core\SearchAdvance\SearchAdvance;
use Nicotec\CrmBundle\Entity\SearchMemory;
use Nicotec\CrmBundle\Services\User\UserSecurityHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-public/test', name: 'public_test_')]
class TestController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em,
                                private UserSecurityHandler    $userSecurity)
    {
    }

//    #[Route('/advance/results', name: 'advanceResults', methods: ['GET', 'POST'])]
//    public function advanceResults(Request $request, SearchAdvance $searchAdvance): JsonResponse
    #[Route('/advance/results', name: 'advanceResults', methods: ['GET', 'POST'])]
    public function advanceResults(Request $request, SearchAdvance $searchAdvance): JsonResponse
    {
//        $params = $request->toArray();
        $searchMemory = $this->em->find(SearchMemory::class, '2e8b3ead-e95c-481b-8be7-4e99a74d3c55');
//      $searchAdvance->createQueryBuilder($searchMemory->getEntityName(), $searchMemory->getMemories());
        $results = $searchAdvance->createQueryBuilder('Nicotec\ShareholderBundle\Entity\Shareholder', $searchMemory->getMemories());
//        $results->execute
        return $this->json([
            'count' => $searchAdvance->count()
        ]);
    }
}
