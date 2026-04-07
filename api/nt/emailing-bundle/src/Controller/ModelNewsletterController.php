<?php

namespace Nicotec\EmailingBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Entity\ModelNewsletterLang;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-model-newsletters', name: 'model_newsletters_')]
class ModelNewsletterController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/languages-available/{modelNewsletter}', name: 'language_available', methods: ['GET'])]
    public function getLanguageAvailable(ModelNewsletter $modelNewsletter): JsonResponse
    {
        $languagesAvailable = $this->em->getRepository(ModelNewsletter::class)->getLanguagesAvailable($modelNewsletter);

        return $this->json([
            'languagesAvailable' => $languagesAvailable,
        ]);
    }

    #[Route('/add-language/{modelNewsletter}/{language}', name: 'add_language', methods: ['GET'])]
    public function getAddLanguage(ModelNewsletter $modelNewsletter, string $language): JsonResponse
    {
        $this->em->getRepository(ModelNewsletterLang::class)->addLanguage($modelNewsletter, $language);

        return $this->json([
            'success' => true
        ]);
    }

//    #[Route('/delete-language/{modelNewsletter}/{language}', name: 'addLanguage', methods: ['GET'])]
//    public function deleteLanguage(ModelNewsletter $modelNewsletter, string $language): JsonResponse
//    {
//        $this->em->getRepository('NicotecEmailingBundle:ModelNewsletterLang')->deleteLanguage($modelNewsletter, $language);
//
//        return $this->json([
//            'success' => true
//        ]);
//    }

    #[Route('/duplicate/{modelNewsletterOld}', name: 'duplicate', methods: ['GET'])]
    public function duplicate(ModelNewsletter $modelNewsletterOld): JsonResponse
    {
        $modelNewsletter = $this->em->getRepository(ModelNewsletter::class)->duplicate($modelNewsletterOld);

        return $this->json([
            'id' => $modelNewsletter->getId()
        ]);
    }
}
