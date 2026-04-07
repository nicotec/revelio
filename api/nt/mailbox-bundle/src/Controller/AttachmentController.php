<?php

namespace Nicotec\MailboxBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Nicotec\MailboxBundle\Repository\EmailAttachmentRepository;
use Nicotec\MailboxBundle\Repository\EmailRepository;
use Nicotec\MailboxBundle\Services\Directory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntmb-attachments', name: 'attachments_')]
class AttachmentController extends AbstractController
{
    /** @todo à déplacer dans un fichier list */
    const ImageFormats = [
        'tif', 'tiff', 'gif', 'jpeg', 'jpg', 'jif', 'jfif', 'jp2', 'jpx', 'j2k', 'j2c', 'fpx', 'pcd', 'png', 'bmp', 'raw',
    ];

    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/upload/{email}/is-attachement/{isAttachement}', name: 'upload', methods: ['POST'])]
    public function upload(Email $email, bool $isAttachement, RequestStack $requestStack, EmailRepository $emailRepository, Directory $directory): JsonResponse
    {
        /* @todo ajouter les extensions interdites *.exe *.sh ... */

        $filesImport = [];

        /** @var UploadedFile $file */
        foreach ($requestStack->getCurrentRequest()->files->all() as $file) {
            $emailAttachment = (new EmailAttachment())
                ->setName($file->getClientOriginalName())
                ->setSize($file->getSize())
                ->setExtension($file->getClientOriginalExtension());

            if ($isAttachement) {
                $email->addEmailAttachment($emailAttachment);

                $this->em->persist($emailAttachment);
                $this->em->flush();
            }

            $fileName = $emailAttachment->getNameDirectory() . '.' . $emailAttachment->getExtension();

            $file->move($directory->getDirEmail($email), $fileName);

            $urlFile = $directory->getUrlEmail($email) . '/' . $fileName;

            $filesImport[] = [
                'url' => $urlFile,
                'size' => $emailAttachment->getSize(),
                'extension' => $emailAttachment->getExtension(),
            ];
        }

        return $this->json($filesImport);
    }

    #[Route('/view/{attachmentId}.{extension}', name: 'view', methods: ['GET'])]
    public function view($attachmentId, EmailAttachmentRepository $emailAttachmentRepository, Directory $directory): Response
    {
        $ea = $emailAttachmentRepository->find($attachmentId);

        if ($ea) {
            if (in_array($ea->getExtension(), self::ImageFormats)) {
                $fs = new Filesystem();

                if ($fs->exists($directory->getDirEmailFile($ea))) {
                    $response = new BinaryFileResponse($directory->getDirEmailFile($ea));
                    $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $ea->getName());
                    $response->setStatusCode(200);

                    return $response;
                }
            }
        }

        return new Response('Error : file not exist ' . $attachmentId);
    }

    #[Route('/attachment/{attachmentId}', name: 'attachment', methods: ['POST'])]
    public function attachment(string $attachmentId, EmailAttachmentRepository $emailAttachmentRepository, Directory $directory): Response
    {
        $ea = $emailAttachmentRepository->find($attachmentId);

        if ($ea) {
            $fs = new Filesystem();

            $file = $directory->getDirEmail($ea->getEmail());

            if ($fs->exists($file)) {
                $finder = new Finder();
                $finder->in($file);
                $finder->name($ea->getNameDirectory());

                foreach ($finder->files() as $file) {
                    $response = new Response();
                    $response->headers->set('Content-Type', 'application/' . $ea->getExtension());
                    $response->headers->set('Content-Disposition', 'attachment; filename=' . $ea->getName());
                    $response->headers->set('Content-Length', $ea->getSize());
                    $response->setContent($file->getContents());

                    return $response;
                }
            }
        }

        return new Response('Error : file not exist ' . $attachmentId);
    }





//    #[Route('/attachment/{emailId}', name: 'send', methods: ['POST'])]
//    public function send($emailId, RequestStack $requestStack, EmailRepository $emailRepository): JsonResponse
//    {
//        $email = $emailRepository->find($emailId);
//
//        $fs = new Filesystem();
//
//        /** @var FileBag $file */
//        foreach ($requestStack->getCurrentRequest()->files as $file) {
//            $ea = new EmailAttachment();
//            $ea->setEmail($email);
//            $ea->generateFilenameCustom();
//
//            $this->em->persist($ea);
//            $this->em->flush();
//
//            $dirFile = $this->directory->getDirAttachmentFile($ea);
//
//            if (!$fs->exists($dirFile)) {
//                $fs->dumpFile($dirFile, $file->get('file'));
//            }
//        }
//
//        return $this->json([], 200);
//    }
//
//    #[Route('/attachment/{id}', name: 'send', methods: ['DELETE'])]
//    public function delete($id, EmailAttachmentRepository $emailAttachmentRepository): JsonResponse
//    {
//        $ea = $emailAttachmentRepository->find($id);
//        $file = $this->directory->getDirAttachmentFile($ea);
//
//        $this->em->remove($ea);
//        $this->em->flush();
//
//        $fs = new Filesystem();
//        if (!$fs->exists($file)) {
//            $fs->remove($file);
//        }
//
//        return $this->json([], 200);
//    }
}
