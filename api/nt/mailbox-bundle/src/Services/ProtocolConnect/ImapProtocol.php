<?php

namespace Nicotec\MailboxBundle\Services\ProtocolConnect;

use DateTime;
use Exception;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use PhpImap\Mailbox;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\Mime\Address;

/** https://github.com/barbushin/php-imap */
class ImapProtocol extends ProtocolConnectAbstract
{
    /**
     * @var array|Mailbox[]
     */
    private array $mailboxImaps = [];

    public static function name(): string
    {
        return 'imap';
    }

    public function getMessages(): void
    {
        foreach ($this->account->getConnectSetup() as $imap) {
            $this->mailReadLogger->debug($this->prefixLog('imap'), [
                'address' => $this->account->getAddress(),
                'imap' => $imap,
            ]);

            $this->getMessagesByMailbox(new Mailbox(
                $imap,
                $this->account->getLogin(),
                $this->account->getPassword(),
                $this->ntMailboxStorage,
                $this->account->getServerEncoding()
            ));
        }
    }

    public function getMessagesByMailbox(Mailbox $mailbox): void
    {
        $isValid = true;
        $mailsIds = false;

        try {
            $mailsIds = $mailbox->searchMailbox();
            $this->account->setIsConnectError(false);
            $this->account->setConnectErrorMessage(null);
        } catch (Exception $ex) {
            $this->mailReadLogger->error($this->prefixLog('imap connection failed'), ['mss' => $ex->getMessage()]);
            $isValid = false;

            $this->account->setIsConnectError(true);
            $this->account->setConnectErrorMessage($ex->getMessage());
        }

        $this->em->flush();

//        $mailbox->expungeDeletedMails();

        if ($isValid) {
            if (!$mailsIds) {
                $this->mailReadLogger->info($this->prefixLog('mailbox is empty'));
            }

            foreach ($mailsIds as $mailId) {
                $this->mailReadLogger->info($this->prefixLog('email_read'), ['id' => $mailId]);

                $mail = $mailbox->getMail($mailId);

                if (!$this->em->getRepository(Email::class)->findOneBy(['externalId' => $mailId])) {
                    $email = (new Email())
                        ->setAccount($this->account)
                        ->setExternalId($mailId)
                        ->setFromAddress([new Address($mail->fromAddress)])
                        ->setCcs($mail->cc)
                        ->setBccs($mail->bcc)
                        ->setSubject($mail->subject)
                        ->setHtmlBody($mail->textHtml)
                        ->setTextBody($mail->textPlain)
                        ->setDateReceived(new DateTime($mail->date));

                    $emailOrigin = $this->em->getRepository(Email::class)->detectOrigin($email);
                    $email->setEmailOrigin($emailOrigin);

                    $this->em->persist($email);
                    $this->em->flush();

                    if ($mail->hasAttachments()) {
                        foreach ($mail->getAttachments() as $attachment) {
                            $this->mailReadLogger->info($this->prefixLog('attachment'), ['filePath' => $attachment->filePath]);

                            $sfi = new SplFileInfo($attachment->filePath, false, false);

                            $emailAttachment = (new EmailAttachment())
                                ->setEmail($email)
                                ->setName($attachment->name)
                                ->generateNameDirectory()
                                ->setExtension($sfi->getExtension())
                                ->setSize($sfi->getSize());

                            $fs = new Filesystem();

                            $fsFinal = $this->directory->getDirEmail($email);

                            $fs->mkdir($fsFinal);

                            $attachment->setFilePath($fsFinal . '/' . $emailAttachment->getNameDirectory());
                            $attachment->saveToDisk();

                            $this->em->persist($emailAttachment);

                            $email->addEmailAttachment($emailAttachment);

                            unset($sfi);
                        }

                        $this->em->flush();
                    }

                    //                $mailbox->deleteMail($mailId);
                    /** @todo à finir */
//                    $this->em->getRepository('NicotecMailboxBundle:Label')->associate($email);
                }
            }

//            $mailbox->expungeDeletedMails();
//            $this->em->getRepository('NicotecMailboxBundle:Email')->cleanSpam($this->account);
        }
    }

    public function deleteMessage(string $id)
    {
        $this->getMailbox()->deleteMail($id);
    }
}
