<?php

namespace Nicotec\EmailingBundle\Controller;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Message\CampaignSend;
use Nicotec\EmailingBundle\Services\MessageBusEmailing;
use Nicotec\EmailingBundle\Services\RecipientAddManagement;
use Nicotec\EmailingBundle\Services\SendTask;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/ntem-campaigns/prepare', name: 'campaigns_prepare_')]
class CampaignPrepareController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em, private SendTask $sendTask)
    {
    }

    #[Route('/preview-model/{modelNewsletter}/{language}', name: 'preview_model', methods: ['GET'])]
    public function previewModel(RecipientAddManagement $recipientAddManagement, ModelNewsletter $modelNewsletter, string $language): JsonResponse
    {
        $campaign = $this->em->getRepository(Campaign::class)->createModelToCampaign($modelNewsletter, null, true);
        $campaignLang = $this->em->getRepository(CampaignLang::class)->findOneBy(['campaign' => $campaign, 'language' => $language]);

        $recipient = $recipientAddManagement->addRecipientUserEmailing($campaign, $language);

        $recipientAddManagement->addRecipientsArray($campaign, [$recipient]);

        return $this->json([
            'success' => true,
            'link' => $this->generateUrl(PublicController::RoutePreview, [
                'campaignLang' => $campaignLang->getId(),
                'recipient' => $recipient->getId(),
            ], UrlGeneratorInterface::ABSOLUTE_URL)
        ]);
    }

    #[Route('/send-model/{modelNewsletter}/{language}', name: 'send_model', methods: ['POST'])]
    public function sendModel(RecipientAddManagement $recipientAddManagement, Request $request, ModelNewsletter $modelNewsletter, string $language): JsonResponse
    {
        $requests = $request->toArray();

        $campaign = $this->em->getRepository(Campaign::class)->createModelToCampaign($modelNewsletter, new DateTime(), true);
        $recipients = $recipientAddManagement->addRecipientsList($campaign, $requests['emails']);

//        $this->sendTask->send($campaign, true);

        return $this->json([
            'recipients' => $recipients,
        ]);
    }

    #[Route('/send/{campaign}', name: 'send', methods: ['GET'])]
    public function send(?Campaign $campaign, MessageBusEmailing $busEmailing): JsonResponse
    {
        if (!$campaign) {
            return $this->json(['error' => false], 500);
        }

//        $this->sendTask
////            ->setTopic($message->getTopic())
//            ->sendCampaign($campaign->getId());
//        die('*****');

        $busEmailing->dispatch(new CampaignSend($campaign->getId()));

        return $this->json(['campaignId' => $campaign->getId()]);
    }

    #[Route('/export/{campaignId}', name: 'export', methods: ['GET'])]
    public function export(string $campaignId): Response
    {
        $splFileInfo = $this->em->getRepository(Campaign::class)->export($campaignId);

        $response = new Response();
        $response->headers->set('Content-Type', 'application/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename=' . $splFileInfo->getFilename());
        $response->headers->set('Content-Length', $splFileInfo->getSize());
        $response->setContent($splFileInfo->getContents());

        return $response;
    }

//    /** @todo ??? */
//    #[Route('/publish/{campaign}', name: 'publish', methods: ['POST'])]
//    public function publish(?Campaign $campaign, HubInterface $hub): JsonResponse
//    {
//        $url = $this->generateUrl('api_ntem_send_send', [
//            'campaign' => $campaign,
//        ]);
//
//        $update = new Update(
//            'https://example.com/books/1',
//            json_encode(['status' => 'OutOfStock']),
//            true // private
//        );
//
//        // Publisher's JWT must contain this topic, a URI template it matches or * in mercure.publish or you'll get a 401
//        // Subscriber's JWT must contain this topic, a URI template it matches or * in mercure.subscribe to receive the update
//        $hub->publish($update);
//
//        return $this->json(['success' => 'private update published!']);
//    }

}
