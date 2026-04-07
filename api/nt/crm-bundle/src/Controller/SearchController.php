<?php

namespace Nicotec\CrmBundle\Controller;

use Nicotec\CrmBundle\Core\SearchAdvance\SearchAdvance;
use Nicotec\CrmBundle\Services\Search\General\SearchBar;
use Nicotec\CrmBundle\Services\Search\Emails\SearchEmails;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[Route('/ntcrm-search', name: 'search_')]
class SearchController extends AbstractController
{
    /** @deprecated Juste un test pour voir le rendu des variables POST */
    #[Route('/results', name: 'results', methods: ['POST'])]
    public function results(HttpClientInterface $client, Request $request): JsonResponse
    {
        $params = $request->toArray();

        $request->getBaseUrl();

//        $response = $client->request(
//            'GET',
//            $params['route']
//        );

        return $this->json([...$params, 'url' => $request->getUriForPath('/' . $params['route'])]);
    }

//    #[Route('/bar/{text}', name: 'bar', methods: ['GET'])]
//    public function bar(SearchBar $searchBar, string $text): JsonResponse
//    {
//        return $this->json($searchBar->getResults($text));
//    }

    #[Route('/emails/{text}', name: 'emails', methods: ['GET'])]
    public function emails(SearchEmails $searchEmails, string $text): JsonResponse
    {
        return $this->json($searchEmails->getResults($text));
    }

    #[Route('/advance/results', name: 'advanceResults', methods: ['GET', 'POST'])]
    public function advanceResults(Request $request, SearchAdvance $searchAdvance): JsonResponse
    {
        $params = $request->toArray();
        $searchAdvance->createQueryBuilder('App\Entity\\' . ucfirst($params['table']), $params['data']);

        return $this->json([
            'count' => $searchAdvance->count()
        ]);
    }

    #[Route('/advance/count', name: 'advanceCount', methods: ['POST'])]
    public function advanceCount(Request $request, SearchAdvance $searchAdvance): JsonResponse
    {
        $params = $request->toArray();
        $searchAdvance->createQueryBuilder('App\Entity\\' . ucfirst($params['table']), $params['data']);

        return $this->json($searchAdvance->execute(
            $request->request->get('page', 1),
            $request->request->get('limit', 25)
        ));
    }
}
