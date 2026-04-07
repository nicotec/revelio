<?php

namespace Nicotec\EmailingBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Services\EmailMarketingSelect;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-domains', name: 'domains_')]
class DomainController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/history/email', name: 'email_history', methods: ['GET'])]
    public function emailHistory(): JsonResponse
    {
        $data = $this->em->getRepository(ModelNewsletter::class)->getLastEmailUse();

        return $this->json($data);
    }

    #[Route('/marketings/list', name: 'marketings', methods: ['GET'])]
    public function marketings(EmailMarketingSelect $emailMarketingSelect): JsonResponse
    {
        $data = [];

        foreach ($emailMarketingSelect->getEmailMarketingSelectAll() as $name => $tabs) {
            $data[] = [
                'id' => $name,
                'title' => $name,
                'spfDomain' => $tabs->getSpfDomain(),
            ];
        }

        return $this->json($data);
    }
}
