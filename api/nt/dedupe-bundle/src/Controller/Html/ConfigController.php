<?php

namespace Nicotec\DedupeBundle\Controller\Html;

use Nicotec\DedupeBundle\Component\Controller\DedupeControllerInterface;
use Nicotec\DedupeBundle\Form\FusionOptionHandler;
use Nicotec\DedupeBundle\Form\FusionOptionType;
use Nicotec\DedupeBundle\Services\DedupeLocale;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Twig\Environment;

#[Route("/config", name: "ntde_")]
class ConfigController extends AbstractController implements DedupeControllerInterface
{
    public function __construct(private DedupeLocale $dedupeLocale, Environment $twig, string $ntDedupeTwigParent)
    {
        $twig->addGlobal('twig_parent', $ntDedupeTwigParent);
        $twig->addGlobal('root_prefix', 'ntde_');
    }

    #[Route("/index", name: "index")]
    public function index(): Response
    {
        $modelConfigs = [];
        foreach ($this->dedupeLocale->getModelConfigs() as $modelConfig) {
            $modelConfigs[] = [
                'name' => $modelConfig->getName(),
                'trans' => $modelConfig->getTrans(),
            ];
        }

        return $this->render('@NicotecDedupe/Dedupe/index.html.twig', [
            'modelConfigs' => $this->dedupeLocale->getModelConfigs(),
        ]);
    }

    #[Route("/stat", name: "stat")]
    public function stat(): Response
    {
        return $this->render('@NicotecDedupe/Dedupe/stat.html.twig', [
            'profiles' => $this->dedupeLocale->getProfileAll(),
        ]);
    }

    #[Route("/select/{modelName}", name: "select")]
    public function select(string $modelName): Response
    {
        $modelConfig = $this->dedupeLocale->getModelConfig($modelName);

        return $this->render('@NicotecDedupe/Dedupe/select.html.twig', [
            'modelNameTrans' => $modelConfig->getTrans(),
            'modelName' => $modelConfig->getName(),
            'profiles' => $modelConfig->getProfileMapper()->getProfileConfigs(),
            'attributes' => $modelConfig->getAttributes(),
            'querys' => $modelConfig->getQuerys(),
        ]);
    }

    #[Route("/calculation", name: "calculation")]
    public function calculation(Request $request): RedirectResponse
    {
        $profile = $this->dedupeLocale->getProfileBy(
            $request->get('model'),
            $request->get('query'),
            $request->get('profile'),
            $request->get('firstAttributes'),
            $request->get('percentSimilar'),
            $request->get('lastAttributes'),
            $request->get('percentResultAuthorize')
//            , true
        );

        return $this->redirectToRoute('ntde_result', [
            'profileId' => $profile->getId(),
        ]);
    }

    #[Route("/result/{profileId}", name: "result")]
    public function result(Request $request, string $profileId): Response
    {
        $profile = $this->dedupeLocale->getProfileById($profileId);
        $modelConfig = $this->dedupeLocale->getModelConfig($profile->getModelName());

        $ar = $this->dedupeLocale->getAssemblyResult($profileId)->findFusionsByIsNoValid($request->get('percentMin', 100));
        $pager = $ar->getPager($request->get('page', 1), $request->get('maxPerPage', 10));

        return $this->render('@NicotecDedupe/Result/index.html.twig', [
            'ar' => $ar,
            'pager' => $pager,
            'modelName' => $modelConfig->getName(),
            'modelNameTrans' => $modelConfig->getTrans(),
            'modelNameTwig' => 'Dedupe/Model/' . Container::underscore($profile->getModelName()) . '.html.twig', //@todo getTwigDir
//            'modelNameTwig' => $dedupeTwig->getTwigDir($profile->getModelName()), //@todo getTwigDir
        ]);
    }

    //Pouce is ok ou non
    #[Route("/movement-all/{profileId}/type/{type}", name: "movementAll")]
    public function movementAll(Request $request, string $profileId, string $type): RedirectResponse
    {
        $ar = $this->dedupeLocale->getAssemblyResult($profileId)->findFusionsByIsNoValid($request->get('percentMin'));

        $this->dedupeLocale->movement($profileId, $type, $ar->getFusionIds());

        return $this->redirectToRoute('ntde_result', [
            'profileId' => $profileId,
            'percentMin' => $request->get('percentMin') - 10,
        ]);
    }

    //Case à cocher
    #[Route("/movement/{profileId}", name: "movement")]
    public function movement(Request $request, string $profileId): RedirectResponse
    {
        if ($request->get('fusions')) {
            $this->dedupeLocale->movement($profileId, $request->get('type'), array_keys($request->get('fusions')), true);
        }

        return $this->redirectToRoute('ntde_result', [
            'profileId' => $profileId,
            'percentMin' => $request->get('percentMin'),
            'page' => $request->get('page'),
            'maxPerPage' => $request->get('maxPerPage'),
        ]);
    }

    #[Route("/movement-reset/{profileId}", name: "movementReset")]
    public function movementReset(Request $request, string $profileId): RedirectResponse
    {
        $this->dedupeLocale->movementAllReset($profileId);

        return $this->redirectToRoute('ntde_result', [
            'profileId' => $profileId,
            'percentMin' => $request->get('percentMin'),
        ]);
    }

    #[Route("/profile-reset/{profileId}", name: "profileReset")]
    public function profileReset(Request $request, string $profileId): RedirectResponse
    {
        $this->dedupeLocale->removeProfileById($profileId);

        return $this->redirectToRoute('ntde_index');
    }

    #[Route("/fusion-options/{profileId}", name: "fusionOptions")]
    public function fusionOptions(Request $request, string $profileId): Response
    {
        $profile = $this->dedupeLocale->getProfileById($profileId);
        $modelConfig = $this->dedupeLocale->getModelConfig($profile->getModelName());

        $form = $this->createForm(FusionOptionType::class, $profile->getDataConfig(), [
            'method' => 'post',
            'om' => $this->dedupeLocale->getObjectManager(),
            'modelConfig' => $modelConfig,
            'profile' => $profile,
        ]);

        $handler = new FusionOptionHandler($form, $request, $this->dedupeLocale->getObjectManager(), $profile);
        if ($handler->process()) {
            return $this->redirectToRoute('ntde_result', [
                'profileId' => $profileId,
            ]);
        }

        return $this->render('@NicotecDedupe/Result/questions.html.twig', [
            'modelName' => $modelConfig->getName(),
            'modelNameTrans' => $modelConfig->getTrans(),
            'form' => $form->createView(),
        ]);
    }

    #[Route("/fusion/{profileId}", name: "fusion")]
    public function fusion(Request $request, string $profileId): Response|RedirectResponse
    {
        $profile = $this->dedupeLocale->getProfileById($profileId);

        if (!$profile->getDataConfig()) {
            return $this->fusionOptions($request, $profileId);
        }

        $this->dedupeLocale->fusionByProfileId($profileId);

        return $this->redirectToRoute('ntde_result', [
            'profileId' => $profileId,
            'percentMin' => $request->get('percentMin'),
        ]);
    }
}
