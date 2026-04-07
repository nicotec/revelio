<?php

namespace Nicotec\EventBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\EventLang;
use Nicotec\EventBundle\Services\Directory;
use Nicotec\EventBundle\Entity\Event;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\ByteString;

#[Route('/ntevent-events', name: 'events_')]
class EventController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/languages-available/{event}/{languageInterface}', name: 'language_available', methods: ['GET'])]
    public function getLanguageAvailable(Event $event, string $languageInterface): JsonResponse
    {
        $languagesAvailable = $this->em->getRepository(Event::class)->getLanguagesAvailable($event, $languageInterface);

        return $this->json([
            'languagesAvailable' => $languagesAvailable,
        ]);
    }

    #[Route('/add-language/{event}/{language}', name: 'add_language', methods: ['GET'])]
    public function getAddLanguage(Event $event, string $language): JsonResponse
    {
        $this->em->getRepository(EventLang::class)->addLanguage($event, $language);

        return $this->json([
            'success' => true
        ]);
    }

    #[Route('/image/{event}', name: 'image', methods: ['POST'])]
    public function image(Event $event, EntityManagerInterface $em, RequestStack $requestStack, Directory $directory): JsonResponse
    {
        /** @var UploadedFile $file */
        foreach ($requestStack->getCurrentRequest()->files->all() as $file) {
            if ($event->getImage()) {
                @unlink($directory->getDirEventImage($event));
            }

            $event->setImage(ByteString::fromRandom(10) . '.' . $file->getClientOriginalExtension());

            $em->flush();

            $file->move($directory->getDirEvent($event), $event->getImage());
        }

        return $this->json(['success' => true]);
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
}
