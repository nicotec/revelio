<?php

namespace Nicotec\EmailingBundle\Controller\NtCrmBundle;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\SearchMemory;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Message\RecipientAdd;
use Nicotec\EmailingBundle\Services\MessageBusEmailing;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\ParameterBag;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-campaigns/crm', name: 'campaigns_')]
class CampaignCrmBundleController extends AbstractController
{
    #[Route('/async-create-sm', name: 'asyncCreateSm', methods: ['POST'])]
    public function asyncCreateBySearchMemory(
        EntityManagerInterface $em,
        Request                $request,
        MessageBusEmailing     $busEmailing,
    ): JsonResponse
    {
        $pb = new ParameterBag($request->toArray());

        $searchMemory = $em->getRepository(SearchMemory::class)->find($pb->get('searchMemory'));

        if (!$searchMemory) {
            return $this->json(['error' => 'searchMemory 0'], 500);
        }

        $modelNewsletter = $em->getRepository(ModelNewsletter::class)->find($pb->get('modelNewsletter'));

        if (!$modelNewsletter) {
            return $this->json(['error' => 'modelNewsletter 0'], 500);
        }

        $dateSubmit = new DateTime($pb->get('dateSubmit'));

        $campaign = $em->getRepository(Campaign::class)->createModelToCampaign($modelNewsletter, $dateSubmit);

        $busEmailing->dispatch(new RecipientAdd(
            $campaign->getId(),
            $searchMemory->getClassName(),
            $searchMemory->getDql(),
            $searchMemory->getNbResult(),
        ));

        return $this->json(['campaignId' => $campaign->getId()]);
    }
}
