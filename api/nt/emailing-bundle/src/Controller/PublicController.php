<?php

namespace Nicotec\EmailingBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Repository\MachineLearningRepository;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Entity\Subscription;
use Nicotec\EmailingBundle\Services\Directory;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;
use Nicotec\EmailingBundle\Services\Search\SearchGeneralEmailing;
use Nicotec\EmailingBundle\Services\ThumbnailThumIo;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-public', name: 'public_')]
class PublicController extends AbstractController
{
    const RouteOpen = 'api_ntem_public_open';
    const RoutePreview = 'api_ntem_public_preview';
    const RouteLink = 'api_ntem_public_link';
    const RouteLinkShort = 'api_ntem_public_linkShort';
    const RouteUnsubscribe = 'api_ntem_public_unsubscribe';

    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/search', name: 'search', methods: ['GET'])]
    public function search(SearchGeneralEmailing $searchGeneralEmailing): JsonResponse
    {
        $searchGeneralEmailing->ini('gobain');

        return $this->json($searchGeneralEmailing->getResults());
    }

    #[Route('/ml', name: 'ml', methods: ['GET'])]
    public function ml(MachineLearningRepository $machineLearningRepository)
    {
        $machineLearningRepository->editBySlug($this->getUser(), 'ertrtertert');
//        $thumbnailThumIo->saveImg('https://www.google.com/', '11111111111.png');
//        $thumbnailThumIo->saveImg('https://www.icm46.fr/wp-content/uploads/2019/02/pdfVide.pdf');
        die;
    }

    #[Route('/thumbnail', name: 'thumbnail', methods: ['GET'])]
    public function thumbnail(ThumbnailThumIo $thumbnailThumIo)
    {
//        $thumbnailThumIo->saveImg('https://www.google.com/', '11111111111.png');
        $thumbnailThumIo->saveImg('https://www.icm46.fr/wp-content/uploads/2019/02/pdfVide.pdf');
        die;
    }

    #[Route('/open/{recipient}/' . Directory::NAME_OPEN_GIF, name: 'open', methods: ['GET'])]
    public function open(Directory $directory, ?Recipient $recipient): Response
    {
        if (!$recipient) {
            return $this->renderError();
        }

        $this->em->getRepository(Recipient::class)->read($recipient);

        return (new BinaryFileResponse($directory->dirOpenGif()))
            ->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, Directory::NAME_OPEN_GIF)
            ->setStatusCode(200);
    }

    #[Route('/link/{linkCampaignLang}/{recipient}', name: 'link', methods: ['GET'])]
    public function link(?LinkCampaignLang $linkCampaignLang, ?Recipient $recipient): Response
    {
        if (!$linkCampaignLang || !$recipient) {
            return $this->renderError();
        }

        $this->em->getRepository(LinkClick::class)->add($linkCampaignLang, $recipient);

        return $this->redirect($linkCampaignLang->getUrlOrigin());
    }

    #[Route('/short/{slugsString}', name: 'linkShort', methods: ['GET'])]
    public function short(string $slugsString): Response
    {
        $slugs = explode('|', $slugsString);

        if (count($slugs) < 2) {
            return $this->renderError();
        }

        $recipient = $this->em->getRepository(Recipient::class)->findOneBy(['slug' => $slugs[0]]);
        $linkCampaignLang = $this->em->getRepository(LinkCampaignLang::class)->findOneBy(['slug' => $slugs[1]]);

        if (!$linkCampaignLang || !$recipient) {
            return $this->renderError();
        }

        $this->em->getRepository(LinkClick::class)->add($linkCampaignLang, $recipient);

        return $this->redirect($linkCampaignLang->getUrlOrigin());
    }

    #[Route('/preview/{campaignLang}/{recipient}', name: 'preview', methods: ['GET'])]
    public function preview(DomHtmlAnalyse $domHtmlAnalyse, ?CampaignLang $campaignLang, ?Recipient $recipient): Response
    {
        if (!$campaignLang || !$recipient) {
            return $this->renderError();
        }

        $this->em->getRepository(Recipient::class)->read($recipient);

        return new Response($domHtmlAnalyse->htmlView($campaignLang, $recipient));
    }

    /** @todo $recipient->getLanguage() -> traduction render twig */
    #[Route('/unsubscribe/{campaignLang}/{recipient}', name: 'unsubscribe', methods: ['GET'])]
    public function unsubscribe(?CampaignLang $campaignLang, ?Recipient $recipient): Response
    {
        if (!$campaignLang || !$recipient) {
            return $this->renderError();
        }

        $rr = $this->em->getRepository(Recipient::class);
        $rr->read($recipient);

        return $this->render('@NicotecEmailing/public/subscribes.html.twig', [
            'routeNameUnsubscribe' => self::RouteUnsubscribe,
            'recipient' => $rr->getEntityCrm($recipient),
            'recipientSubscriptions' => $rr->getSubscriptionsByRecipient($recipient),
//            'subsCurrent' => $this->em->getRepository(Subscription::class)->findByTable($recipient->getModelName()),
            'subscriptions' => $this->em->getRepository(Subscription::class)->findAll(),
//            'subsOther' => $this->em->getRepository(Subscription::class)->findInverseByTable($recipient->getModelName()),
        ]);
    }

    private function renderError(): Response
    {
        return $this->render('@NicotecEmailing/public/errors.html.twig');
    }
}
