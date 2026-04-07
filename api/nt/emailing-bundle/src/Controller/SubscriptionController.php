<?php

namespace Nicotec\EmailingBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\External\NtEmailingAll;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Entity\Subscription;
use Nicotec\EmailingBundle\Services\Directory;
use Nicotec\EmailingBundle\Services\SendTask;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-subscription', name: 'subscription_')]
class SubscriptionController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/all', name: 'all', methods: ['GET'])]
    public function all(): JsonResponse
    {
        $subscriptions = $this->em->getRepository(Subscription::class)->hydrateAll();
        $countSum = $this->em->getRepository(Subscription::class)->countSum();

        $subscriptionsTab = [];
        foreach ($subscriptions as $key => $subscription) {
            $id = (string)$subscription['id'];
            $subscriptionsTab[$key] = $subscription;
            $subscriptionsTab[$key]['countSubscriptions'] = (isset($countSum[$id])) ? $countSum[$id] : 0;
        }

        return $this->json([
            'subscriptions' => $subscriptionsTab,
            'total' => $countSum['total'],
        ]);
    }
}
