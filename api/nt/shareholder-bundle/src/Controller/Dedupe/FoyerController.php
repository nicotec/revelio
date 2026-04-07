<?php

namespace Nicotec\ShareholderBundle\Controller\Dedupe;

use Nicotec\DedupeBundle\Component\Controller\DedupeControllerInterface;
use Nicotec\DedupeBundle\Services\DedupeLocale;
use Nicotec\DedupeBundle\Services\DedupeTwig;
use Nicotec\ShareholderBundle\Dedupe\FamilyActionnaireDetection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Twig\Environment;

#[Route("/docs/ntde/foyer", name: "ntde_foyer_")]
class FoyerController extends AbstractController implements DedupeControllerInterface
{
    public function __construct(private ?DedupeLocale $dedupeLocale, Environment $twig, private ?DedupeTwig $dedupeTwig, ?string $ntDedupeTwigParent)
    {
        $twig->addGlobal('twig_parent', $ntDedupeTwigParent);
        $twig->addGlobal('root_prefix', 'ntde_foyer_');
    }

    private function getFoyerDetection($modelName): FamilyActionnaireDetection
    {
        $classname = 'App\Dedupe\Foyer' . ucfirst($modelName) . 'Detection';

        return new $classname($this->dedupeLocale);
    }

    private function getFoyerDetectionByProfileId($profileId)
    {
        $profile = $this->dedupeLocale->getProfileById($profileId);

        if (!$profile) {
            $this->addFlash('error', 'profile');

            //@todo lol
            exit($this->redirectToRoute('ntde_foyer_index'));
        }

        return $this->getFoyerDetection($profile->getModelName());
    }

    #[Route("/index", name: "index")]
    public function index(): Response
    {
        return $this->render('Dedupe/Foyer/index.html.twig');
    }

    #[Route("/calculation", name: "calculation")]
    public function calculation(Request $request): RedirectResponse
    {
        $profile = $this->getFoyerDetection($request->get('modelName'))->getProfile();

        return $this->redirectToRoute('ntde_foyer_result', [
            'profileId' => $profile->getId(),
        ]);
    }

    #[Route("/result/{profileId}", name: "result")]
    public function result(Request $request, $profileId): Response
    {
        $fd = $this->getFoyerDetectionByProfileId($profileId);

        $results = $fd->getResults($request->get('percentMin'));
        $modelConfig = $fd->getDedupeLocale()->getModelConfig($fd->getModelName());

        return $this->render('Dedupe/Foyer/Result/foyerResults.html.twig', [
            'ar' => $results,
            'pager' => $results->getPager($request->get('page'), $request->get('maxPerPage')),
            'modelName' => $this->dedupeTwig->getTwigDir($fd->getTemplateName()),
            'modelNameTrans' => $modelConfig->getTrans(),
            'modelNameTwig' => 'Dedupe/Foyer/index.html.twig',
//            'modelNameTwig' => $this->dedupeTwig->getTwigDir('foyer'),
        ]);
    }

    #[Route("/movement-all/{profileId}/type/{type}", name: "movementAll")]
    public function movementAll(Request $request, $profileId, $type): RedirectResponse
    {
        $this->getFoyerDetectionByProfileId($profileId)->movementAll($type, $request->get('percentMin'));

        return $this->redirectToRoute('ntde_foyer_result', [
            'profileId' => $profileId,
        ]);
    }

    #[Route("/movement/{profileId}", name: "movement")]
    public function movement(Request $request, $profileId): RedirectResponse
    {
        $fd = $this->getFoyerDetectionByProfileId($profileId);

        if ($request->get('fusions')) {
            $fd->movement($request->get('type'), $request->get('fusions'));
        }

        return $this->redirectToRoute('ntde_foyer_result', [
            'profileId' => $profileId,
        ]);
    }

    #[Route("/movement-reset/{profileId}", name: "movementReset")]
    public function movementReset(Request $request, $profileId): RedirectResponse
    {
        $this->getFoyerDetectionByProfileId($profileId)->movementReset();

        return $this->redirectToRoute('ntde_foyer_result', [
            'profileId' => $profileId,
        ]);
    }

    #[Route("/profile-reset/{profileId}", name: "profileReset")]
    public function profileReset(Request $request, $profileId): RedirectResponse
    {
        $this->getFoyerDetectionByProfileId($profileId)->removeProfile();

        return $this->redirectToRoute('ntde_foyer_index');
    }

    #[Route("/foyer-association/{profileId}", name: "association")]
    public function association(Request $request, $profileId): RedirectResponse
    {
        $this->getFoyerDetectionByProfileId($profileId)->association();

        return $this->redirectToRoute('ntde_foyer_result', [
            'profileId' => $profileId,
        ]);
    }

    #[Route("/foyer-reset/{modelName}", name: "reset")]
    public function reset(Request $request): RedirectResponse
    {
        $this->getFoyerDetection($request->get('modelName'))->reset();

        $this->addFlash('success', 'reset');

        return $this->redirectToRoute('ntde_foyer_index');
    }
}
