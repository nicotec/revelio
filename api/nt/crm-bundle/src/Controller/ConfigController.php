<?php

namespace Nicotec\CrmBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\Config;
use Nicotec\CrmBundle\Services\Directory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-config', name: 'config_')]
class ConfigController extends AbstractController
{
    #[Route('/logo', name: 'logo', methods: ['POST'])]
    public function logo(EntityManagerInterface $em, RequestStack $requestStack, Directory $directory): JsonResponse
    {
        /** @var UploadedFile $file */
        foreach ($requestStack->getCurrentRequest()->files->all() as $file) {
            $config = $em->getRepository(Config::class)->current();
            $config->setLogo($file->getClientOriginalName());

            $em->persist($config);
            $em->flush();

            $file->move($directory->getDirLogo(true), 'logo.' . $file->getClientOriginalExtension());
        }

        return $this->json(['success' => true]);
    }
}
