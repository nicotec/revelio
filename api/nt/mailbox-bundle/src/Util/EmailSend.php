<?php

namespace Nicotec\MailboxBundle\Util;

use DateTime;
use Doctrine\ORM\EntityManager;
use Exception;
use Nicotec\MailboxBundle\Model\ContactType;
use Swift_Attachment;
use Swift_Mailer;
use Swift_Message;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Kernel;

/**
 * @deprecated
 * Class EmailSend
 * @package Nicotec\MailboxBundle\Util
 */
class EmailSend
{
    const DIR_NAME_ATTACHMENTS = 'attachments/entrants';
    const DIR_NAME_JOINTS = 'joints';

    private $em;
    private $kernel;
    private $mailer;
    private $date;
    private $rootEntity;
    private $webDirUploadClient;
    private $rootDirUploadClient;
    private $modelSignatures;
    private $modelEmails;
    private $modelReponses;
    private $contactType;
    private $fetchCatEmailentrant;
    private $erreurs = [];
    private $failedRecipients = [];
    private $nbMailSent;

    public function __construct(EntityManager $em, Swift_Mailer $mailer, RequestStack $requestStack, Kernel $kernel)
    {
        $this->em = $em;
        $this->mailer = $mailer;
        $this->request = $requestStack->getCurrentRequest();
        $this->kernel = $kernel;
        $this->date = new DateTime;

        $this->rootEntity = Mailbox::ROOT_ENTITY;
    }

    public function setWebDirUploadClient($webDirUploadClient)
    {
        $this->webDirUploadClient = $webDirUploadClient;
    }

    public function getRootDirUploadClient()
    {
        if (!$this->webDirUploadClient) {
            throw new Exception('pas de dossier public pour les pièces jointes');
        }

        $this->rootDirUploadClient = $this->kernel->getProjectDir() . '/public/' . $this->webDirUploadClient;
    }

    public function getWebDirAttachments()
    {
        return $this->webDirUploadClient . '/' . self::DIR_NAME_ATTACHMENTS;
    }

    public function getRootDirAttachments()
    {
        return $this->getRootDirUploadClient() . '/' . self::DIR_NAME_ATTACHMENTS;
    }

    public function getWebDirJoints()
    {
        return $this->webDirUploadClient . '/' . self::DIR_NAME_JOINTS;
    }

    public function getRootDirJoints()
    {
        return $this->getRootDirUploadClient() . '/' . self::DIR_NAME_JOINTS;
    }

//    /**
//     * Crée un email ou utilise l'existant par son id valide
//     *
//     * @param type $id
//     * @param type $isCreateAutorise
//     * @throws Exception
//     */
//    public function initialize($id = false, $isCreateAutorise = false)
//    {
//        $fetchmail = false;
//
//        if ($id) {
//            $fetchmail = $this->em->getRepository($this->rootEntity . 'Fetchmail')->find($id);
//
//            if (!$fetchmail) {
//                throw new Exception('Fetchmail sans correspondance: ' . $id);
//            }
//        }
//
//        if (!$fetchmail && $isCreateAutorise) {
//            $fetchmailClass = $this->rootEntity . 'Fetchmail';
//
//            $fetchmail = new $fetchmailClass();
//            $fetchmail->setIsBrouillon(true);
//            $fetchmail->setIsSeen(true);
//
//            $this->em->persist($fetchmail);
//            $this->em->flush();
//        }
//
//        $this->fetchmail = $fetchmail;
//
//        return $this;
//    }

    /**
     * @return mixed
     * @throws Exception
     */
    public function getFetchmail()
    {
        if (false === $this->fetchmail instanceof Fetchmail) {
            throw new Exception('erreur instance Fetchmail');
        }

        return $this->fetchmail;
    }

    /**
     * @return FetchmailSignature
     */
    public function getModelSignatures()
    {
        if (!$this->modelSignatures) {
            $this->modelSignatures = $this->em->getRepository($this->rootEntity . 'FetchmailSignature')->findAll();
        }

        return $this->modelSignatures;
    }

    /**
     * @return Email
     */
    public function getModelEmails()
    {
        if (!$this->modelEmails) {
            $this->modelEmails = $this->em->getRepository($this->rootEntity . 'Email')->createQueryBuilder('a')
                ->andWhere('a.isClub = 1')
                ->andWhere('a.isPerso = 0')
                ->orderBy('a.id', 'desc')
                ->getQuery()
                ->execute();
        }

        return $this->modelEmails;
    }

    /**
     * @return FetchmailModelReponse
     */
    public function getModelReponses()
    {
        if (!$this->modelReponses) {
            $this->modelReponses = $this->em->getRepository($this->rootEntity . 'FetchmailModelReponse')->findAll();
        }

        return $this->modelReponses;
    }

    /**
     * @return FetchCatEmailentrant
     */
    public function getFetchCatEmailentrants()
    {
        if (!$this->fetchCatEmailentrant) {
            $this->fetchCatEmailentrant = $this->em->getRepository($this->rootEntity . 'FetchCatEmailentrant')->findAll();
        }

        return $this->fetchCatEmailentrant;
    }

    /**
     * Pour Gdfsuez
     * @return ContactType
     */
    public function getContactTypes()
    {
        if (!$this->contactType) {
            $this->contactType = $this->em->getRepository($this->rootEntity . 'ContactType')->findAll();
        }

        return $this->contactType;
    }

//    /**
//     * Liste des emails pour l'autocompletion dans les réponses
//     * @return array
//     */
//    public function getListeEmails($emailsSelected = [], array $users = [])
//    {
//        $aEmails      = [];
////        $aEmailSelected = [];
//        $aEmailsFinal = [];
//
//        //on transforme
//        foreach ($emailsSelected as $emailSelected) {
//            $aEmails[$emailSelected] = $emailSelected;
//        }
//
//        //Ajout dans la liste de CarnetAdresse
//        $carnetAdresses = $this->em->getRepository($this->rootEntity . 'CarnetAdresse')->findAll();
//        foreach ($carnetAdresses as $carnetAdresse) {
//            if (filter_var($carnetAdresse->getEmail(), FILTER_VALIDATE_EMAIL)) {
//                $aEmails[strtolower($carnetAdresse->getEmail())] = $carnetAdresse->getPrenom() . ' ' . $carnetAdresse->getNom() . ' <' . $carnetAdresse->getEmail() . '>';
//            }
//        }
//
//        //Ajout dans la liste des comptes utilisateurs
//        foreach ($users as $user) {
//            if (filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL)) {
//                $aEmails[strtolower($user->getEmail())] = $user->getPrenom() . ' ' . $user->getNom() . ' <' . $user->getEmail() . '>';
//            }
//        }
//
//        //complément de la listes
//        foreach ($aEmails as $email => $value) {
//            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
//                $isSelected = false;
//                if (false !== in_array(strtolower($email), $emailsSelected)) {
//                    $isSelected = true;
//                }
//
//                $aEmailsFinal[strtolower($email)] = [
//                    'value' => $value,
//                    'isSelected' => $isSelected,
//                ];
//            }
//        }
//
//        return $aEmailsFinal;
//    }

    /**
     * @return FetchmailReponse
     */
    public function getFetchmailResponse()
    {
        $fetchmailReponse = $this->em->getRepository($this->rootEntity . 'FetchmailReponse')->findOneBy([
            'fetchmailId' => $this->getFetchmail(),
            'date'        => null,
        ]);

        return $fetchmailReponse;
    }

    public function getFileAttachments()
    {
        $files = [];
        $a = 0;
        foreach ($this->getFetchmail()->getFetchmailAttachmentss() as $fa) {
            $files[$a]['id'] = $fa->getId();
            $files[$a]['name'] = $fa->getName();
            $files[$a]['pathname'] = $this->getWebDirAttachments() . '/' . $fa->getDirectory() . '/' . $fa->getName();

            $a++;
        }

        return $files;
    }

    public function addAttachments($uploadedFiles)
    {
        if ($uploadedFiles) {
            $directory = '/' . self::DIR_NAME_JOINTS;

            foreach ($uploadedFiles as $uploadedFile) {
                $fa = $this->em->getRepository($this->rootEntity . 'FetchmailAttachments')->findOneBy([
                    'fetchmail' => $this->getFetchmail(),
                    'name'      => $uploadedFile,
                    'directory' => $directory,
                ]);

                if (!$fa) {
                    $faClass = $this->rootEntity . 'FetchmailAttachments';

                    $fa = new $faClass();
                    $fa->setFetchmail($this->getFetchmail());
                    $fa->setName($uploadedFile);
                    $fa->setDirectory($directory);

                    $this->em->persist($fa);
                }
            }

            $this->em->flush();
        }
    }

    /**
     * @todo
     * @version 2.2
     */
    public function removeAttachment()
    {

    }

    public function setIsLueTrue()
    {
        $this->getFetchmail()->setIsSeen(true);

        $this->em->flush();
    }

    public function setIsLueFalse()
    {
        $this->getFetchmail()->setIsSeen(false);

        $this->em->flush();
    }

    public function saveMail($to, $from, $subject, $body, $cc, $bcc)
    {
        $ccs = false;
        $bccs = false;
        $tos = ($to) ? implode(',', $to) : false;

        if ($cc) {
            $ccs = implode(',', $cc);
        }

        if ($bcc) {
            $bccs = implode(',', $bcc);
        }

        $fetchmail = $this->getFetchmail();
        $fetchmail->setToaddress($tos);
        $fetchmail->setFromaddress($from);
        $fetchmail->setSubject($subject);
        $fetchmail->setBodyHtml($body);
        $fetchmail->setBody($body);
        $fetchmail->setCc($ccs);
        $fetchmail->setBcc($bccs);

        $this->em->flush();
    }

    public function saveContactType(ContactType $contactType = null)
    {
        $this->getFetchmail()->setContactType($contactType);

        $this->em->flush();
    }

    public function saveFetchCatEmailentrant(FetchCatEmailentrant $fetchCatEmailentrant = null)
    {
        $this->getFetchmail()->setFetchCatEmailentrant($fetchCatEmailentrant);

        $this->em->flush();
    }

    private function filtreData($data)
    {
        return trim($data);
    }

    private function isEmailValid($email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        }

        return false;
    }

    public function send()
    {
        $fetchmail = $this->getFetchmail();

        $from = false;
        $tos = explode(',', $fetchmail->getToaddress());
        $ccs = explode(',', $fetchmail->getCc());
        $bccs = explode(',', $fetchmail->getBcc());

        //@todo faire fonction anonyme php
        //vérification des emails avant envoi
        $aTos = $aCcs = $aBccs = [];
        foreach ($tos as $to) {
            if (true == $f = $this->filtreData($to)) {
                if ($this->isEmailValid($f)) {
                    $aTos[] = $f;
                }
            }
        }
        foreach ($ccs as $cc) {
            if (true == $f = $this->filtreData($cc)) {
                if ($this->isEmailValid($f)) {
                    $aCcs[] = $f;
                }
            }
        }
        foreach ($bccs as $bcc) {
            if (true == $f = $this->filtreData($bcc)) {
                if ($this->isEmailValid($f)) {
                    $aBccs[] = $f;
                }
            }
        }

        //from
        if ($this->isEmailValid($fetchmail->getFromaddress())) {
            $from = $fetchmail->getFromaddress();
        } else {
            $this->erreurs[] = 'FROM inconnu';
        }

        //to
        if (!$aTos) {
            $this->erreurs[] = 'TO inconnu';
        }

        $subject = $this->filtreData($fetchmail->getSubject());

        $swiftMessage = new Swift_Message();
        $swiftMessage->setSubject($subject)
            ->setFrom($from)
            ->setTo($aTos)
            ->setBcc($aBccs)
            ->setCc($aCcs)
            //@todo setReturnPath
            //->setReturnPath($this->container->getParameter('email_plateforme'))
            ->setBody($fetchmail->getBodyHtml(), 'text/html')
            ->addPart($fetchmail->getBody(), 'text/plain');

        //attachments
        foreach ($fetchmail->getFetchmailAttachmentss() as $fa) {
            $file = $this->getRootDirJoints() . '/' . $fa->getName();

            $swiftMessage->attach(Swift_Attachment::fromPath($file));
        }

        //envoie
        if (!$this->erreurs) {
            $this->nbMailSent = $this->mailer->send($swiftMessage, $this->failedRecipients);
        } else {
            return false;
        }

        if (is_integer($this->nbMailSent) && $this->nbMailSent !== 0) {
            $datetime = new Datetime();
            $fetchmail->setIsSent(true);
            $fetchmail->setIsBrouillon(false);
            $fetchmail->setDateReceived($datetime);

            $fetchmailReponse = $this->em->getRepository($this->rootEntity . 'FetchmailReponse')->findOneBy([
                'fetchmailResponseId' => $this->getFetchmail(),
                'date'                => null,
            ]);
            $fetchmailReponse->setDate($datetime);

            $this->em->flush();

            return true;
        } else {
            $this->erreurs[] = "Une erreur s'est produite lors de l'envoi du mail \n";

            return false;
        }
    }
}
