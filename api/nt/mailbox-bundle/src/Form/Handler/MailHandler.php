<?php

namespace Nicotec\MailboxBundle\Form\Handler;

use DateTime;
use Doctrine\Common\Persistence\ObjectManager;
use JMS\Serializer\Serializer as Serializer2;
use Nicotec\MailboxBundle\Form\Type\MailType;
use Nicotec\MailboxBundle\Model\Mail;
use Swift_Attachment;
use Swift_Mailer;
use Swift_Message;
use Symfony\Component\Form\FormFactory;
use Symfony\Component\Serializer\Serializer;

/**
 * @deprecated
 * Class MailHandler
 * @package Nicotec\MailboxBundle\Form\Handler
 */
class MailHandler
{
    private $om;
    private $formFactory;
    private $serializer;
    private $mailer;

    public function __construct(ObjectManager $om, FormFactory $formFactory, Serializer2 $serializer, Swift_Mailer $mailer)
    {
        $this->om          = $om;
        $this->formFactory = $formFactory;
        $this->serializer  = $serializer;
        $this->mailer      = $mailer;
    }

    public function process($parameters)
    {
        $form = $this->formFactory->create(new MailType, $parameters);
        if ($form->isValid()) {

            $this->success($form);
//            $this->om->persist($data);
//            $this->om->flush();
        }
    }

    public function success($form)
    {
        $mailData = $form->getData();
        $isSend   = $mailData['isSend'];

        unset($mailData['isSend']);

//        function saveMail($to, $from, $subject, $body, $cc, $bcc)
//        {
//            $ccs  = false;
//            $bccs = false;
//            $tos  = ($to) ? implode(',', $to) : false;
//
//            if ($cc) {
//                $ccs = implode(',', $cc);
//            }
//
//            if ($bcc) {
//                $bccs = implode(',', $bcc);
//            }
        $mail = $this->serializer->deserialize($mailData, 'Nicotec\MailboxBundle\Model\Mail', 'json');

//        $fetchmail = $this->getFetchmail();
//        $fetchmail->setToaddress($tos);
//        $fetchmail->setFromaddress($from);
//        $fetchmail->setSubject($subject);
//        $fetchmail->setBodyHtml($body);
//        $fetchmail->setBody($body);
//        $fetchmail->setCc($ccs);
//        $fetchmail->setBcc($bccs);

        $this->em->flush();

        if ($isSend) {
            $this->send($mail);
        }
    }

    public function send(Mail $mail)
    {
        $from = false;
        $tos  = explode(',', $mail->getToaddress());
        $ccs  = explode(',', $mail->getCc());
        $bccs = explode(',', $mail->getBcc());

        //vérification des emails avant envoi
        $aTos  = $aCcs  = $aBccs = [];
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
        if ($this->isEmailValid($mail->getFromaddress())) {
            $from = $mail->getFromaddress();
        } else {
            $this->erreurs[] = 'FROM inconnu';
        }

        //to
        if (!$aTos) {
            $this->erreurs[] = 'TO inconnu';
        }

        $subject = $this->filtreData($mail->getSubject());

        $swiftMessage = new Swift_Message();
        $swiftMessage->setSubject($subject)
            ->setFrom($from)
            ->setTo($aTos)
            ->setBcc($aBccs)
            ->setCc($aCcs)
            //->setReturnPath($this->container->getParameter('email_plateforme'))
            ->setBody($mail->getBodyHtml(), 'text/html')
            ->addPart($mail->getBody(), 'text/plain')
        ;

        //attachments
        foreach ($mail->getAttachments() as $fa) {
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
            $datetime = new DateTime();
            $mail->setIsResponse(true);
            $mail->setIsDraft(false);

            $fetchmailReponse = $this->om->getRepository('FetchmailReponse')->findOneBy([
                'fetchmailResponseId' => $this->getFetchmail(),
                'date' => null,
            ]);
            $fetchmailReponse->setDate($datetime);

            $this->om->flush();

            return true;
        } else {
            $this->erreurs[] = "Une erreur s'est produite lors de l'envoi du mail \n";

            return false;
        }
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
}
