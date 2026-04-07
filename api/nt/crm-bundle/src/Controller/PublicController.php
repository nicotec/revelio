<?php

namespace Nicotec\CrmBundle\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Core\SearchAdvance\SearchAdvance;
use Nicotec\CrmBundle\Services\Search\Emails\SearchEmails;
use Nicotec\ShareholderBundle\Entity\Shareholder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-public', name: 'public_')]
class PublicController extends AbstractController
{
    #[Route('/advance/results', name: 'advanceResults', methods: ['GET', 'POST'])]
    public function advanceResults(Request $request, SearchAdvance $searchAdvance): JsonResponse
    {
//        $params = $request->toArray();
        $requestAll = [
            'table' => Shareholder::class,
            'params' => [
                'firstname' => 'nicolas'
            ]
        ];
        $searchAdvance->createQueryBuilder($requestAll['table'],
//            $requestAll['params']
        );

        return $this->json([
            'count' => $searchAdvance->count(),
            'data' => $searchAdvance->execute(),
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

    #[Route('/create/user', name: 'createUser', methods: ['GET'])]
    public function index(UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $em)
    {
        $user = $em->getRepository(User::class)->findOneBy(['email' => 'supportfdm@fdmanagement.fr']);

        echo '---' . $this->getParameter('database_url');

        if (!$user) {
            die('--');
        }

        $hashedPassword = $passwordHasher->hashPassword($user, 'B69a@)Kv#t5CFy7');
        $user->setPassword($hashedPassword);

        $em->flush();
    }
}
