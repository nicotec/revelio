<?php

namespace Nicotec\MailboxBundle\Workbook;

//use App\Nicotec\Mailbox\EmailContext;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Nicotec\MailboxBundle\Services\Directory;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

/**
 * @todo private EmailContext $emailContext pour les remplacement Actionnaire par exemple
 *
 * https://github.com/mailgun/mailgun-php
 */
class SendWorkbook
{
    public function __construct(private EntityManagerInterface $em,
                                private MailerInterface        $mailer,
                                private Directory              $directory,
//                                private EmailContext $emailContext,
    )
    {
    }

    public function send(string $id): void
    {
        $email = $this->em->find(Email::class, $id);

        if ($email) {
            if ($email->getIsSend() && !$email->getIsSent()) {
                $emailSend = (new TemplatedEmail())
                    ->from(new Address($email->getFromAddress(), $email->getFromName()))
                    //@todo mettre les noms dans
                    ->to(...$this->getAddress($email->getToAddresses()))
                    ->cc(...$this->getAddress($email->getCcs()))
                    ->bcc(...$this->getAddress($email->getBccs()))
                    ->replyTo(...$this->getAddress($email->getReplyTo()))
                    ->priority($email->getPriority())
                    ->subject($email->getSubject())
                    ->htmlTemplate($email->getHtmlBody()) //@todo ??? erreur remplacer par ->html() ?
                    ->textTemplate($email->getTextBody()); //@todo ??? erreur remplacer par ->text() ?
//                ->context($this->emailContext->execute()->all())

                /** @var EmailAttachment $emailAttachment */
                foreach ($email->getEmailAttachments() as $emailAttachment) {
                    $file = $this->directory->getDirEmailFile($emailAttachment);

                    $sfi = new SplFileInfo($file, false, false);

                    if ($sfi->isFile()) {
                        $emailSend->attachFromPath($file, $emailAttachment->getName());
                    }
                }

                $this->mailer->send($emailSend);

                $dt = new DateTime();

                $email->setIsSend(true);
                $email->setDateSend($dt);

                $this->em->flush();
//            echo $email->getHtmlTemplate();
//            die;
//            var_dump($email);
            }
        }
    }

    private function getAddress($address): array
    {
        $r = [];

        if (is_array($address)) {
            foreach ($address as $value) {
                $r[] = (new Address($value));
            }
        } else {
            if ($address) {
                $r[] = (new Address($address));
            }
        }

        return $r;
    }
}
