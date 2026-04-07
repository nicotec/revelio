<?php

namespace Nicotec\EmailingBundle\EmailMarketing;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EmailingBundle\Entity\MailFrom;
use Nicotec\EmailingBundle\EmailMarketing\BounceDetect;
use PhpImap\Mailbox;
use Symfony\Component\Console\Output\OutputInterface;

class InternalImap
{
    private OutputInterface $output;

    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function setOutput(OutputInterface $output): void
    {
        $this->output = $output;
    }

    /**
     * @todo $test remettre à false
     */
    public function readAndClassifyReturns($test = true): int
    {
        $this->output?->writeln('<error>readAndClassifyReturns >> inactif</error>');

        return 0;

        $bounceDetect = new BounceDetect($this->em);

        /** @var MailFrom[] $mailFroms */
        $mailFroms = $this->em->getRepository(MailFrom::class)->findAll();

        foreach ($mailFroms as $mailFrom) {
            foreach ($mailFrom->getImaps() as $imapPath) {
                echo $imapPath;
            }
        }

//        die;

        //"{imap.gmail.com:993/imap/ssl/novalidate-cert}"
        //"{imap.gmail.com:993/imap/ssl/novalidate-cert}[Gmail]/Spam"
        //"{imap.gmail.com:993/imap/ssl/novalidate-cert}saintgobain"
        $nbMailError = 0;
        $a = $b = 0;
        foreach ($mailFroms as $mailFrom) {
            //$mailFrom->setImaps([
            //    '{imap.gmail.com:993/imap/ssl/novalidate-cert}saintgobain',
            //]);
            foreach ($mailFrom->getImaps() as $imapPath) {

//                phpinfo();
//                die;
                ini_set('display_errors', 1);
                error_reporting(E_ALL);

                $imap_path = "{imap.gmail.com:993/imap/ssl/novalidate-cert}saintgobain";
                $email_address = 'emailing@fdmanagement.fr';
                $email_password = 'Fdm\'SuperAdmin';

                $this->output?->writeln('<error>' . $imap_path . '--' . $email_address . '--' . $email_password . '</error>');
                $mbox = imap_open($imap_path, $email_address, $email_password);

                if ($mbox === false) {
                    echo "Connection failed";
                } else {
                    echo "Connected";
                    imap_close($mbox);
                }

//                return 1;
                die('***********************');


//                $mailbox = new Mailbox($imapPath,
                $mailbox = new Mailbox('{imap.gmail.com:993/imap/ssl/novalidate-cert}INBOX',
                    'emailing@fdmanagement.fr',
                    $mailFrom->getPassword(),
                    false,
                    $mailFrom->getServerEncoding());

                try {
                    $this->output?->writeln('<info>Start email: ' . $mailFrom->getEmail() . ' / ' . $imapPath . '</info>');

                    $mailIds = $mailbox->searchMailBox();
                } catch (Exception $e) {
                    $this->output?->writeln('<error>' . $e->getMessage() . '</error>');

                    die('****************************************************');
                    continue;
                }

                foreach ($mailIds as $mailId) {
                    $a++;

                    try {
                        $mail = $mailbox->getMail($mailId);
                    } catch (Exception $e) {
                        $this->output?->writeln('<error>' . $e->getMessage() . '</error>');

                        $nbMailError++;

                        $mailbox->deleteMail($mailId);

                        continue;
                    }

                    $mailTo = key($mail->to);

                    if (!filter_var($mailTo, FILTER_VALIDATE_EMAIL)) {
                        $mailbox->deleteMail($mailId);

                        $this->output?->writeln('<error>' . $mailTo . ' ERROR FORMAT EMAIL</error>');

                        continue;
                    }

                    $this->output?->writeln('<info>mail id: ' . $mailId . '</info>');

                    $bounceDetect->detect($mail);
                    $addressBounce = $bounceDetect->getAddressBounce();

                    $mailInfo = 'senderAddress: ' . $mail->senderAddress . "\n\r"
                        . 'senderHost: ' . $mail->senderHost . "\n\r"
                        . 'senderName: ' . $mail->senderName . "\n\r"
                        . '$mail->fromAddress: ' . $mail->fromAddress . "\n\r"
                        . '$mailTo: ' . $mailTo . "\n\r"
                        . '$mailFrom->getAddress(): ' . $mailFrom->getEmail() . "\n\r"
                        . '$this->bd->getStatusCode(): ' . $bounceDetect->getStatusCode() . "\n\r"
                        . '$this->bd->isStandBy(): ' . $bounceDetect->isStandBy() . "\n\r"
                        . '$this->bd->isAddressBdd(): ' . $bounceDetect->isAddressBdd() . "\n\r"
                        . '$this->bd->getAddressBounce(): ' . $addressBounce . "\n\r";

                    $this->output?->writeln('<info>mail info: ' . $mailInfo . '</info>');

                    $b++;

                    if (strlen($addressBounce) > 0) {
                        $bounce = null;
                        if ($addressBounce) {
                            $bounce = $this->em->getRepository(Bounce::class)->findOneBy([
                                'addressBounce' => $addressBounce,
                            ]);
                        }

                        if (!$bounce || $bounceDetect->isStatusCodeToConfirm()) {
                            $bounce = new Bounce();
                            $this->em->persist($bounce);
                        }

                        /** @var Bounce $bounce */
                        $bounce->setEmail($mail->fromAddress);
                        $bounce->setAddressTo($mailTo);
                        $bounce->setAddressBounce($addressBounce);
                        $bounce->setSubject($mail->subject);
                        $bounce->setTextPlain($mail->textPlain);
                        $bounce->setTextHtml($mail->textHtml);
                        $bounce->setCode($bounceDetect->getStatusCode());
                        $bounce->setStatusInfo($bounceDetect->getStatusInfo());
                        $bounce->setDateReceived(new DateTime($mail->date));
                        $bounce->setIsStandBy($bounceDetect->isStandBy());
                        $bounce->setFinalRecipients($bounceDetect->getFinalRecipients());
                        $bounce->setIsToUpdateBdd(true);

                        if ($bounceDetect->getStatusCode() !== $bounce->getCode()) {
                            $bounce->setError(1);
                        } else {
                            $bounce->setError($bounce->getError() + 1);
                        }

                        $bounceDetect->updateBounce($bounce);

                        $this->output?->writeln('Code: ' . $bounceDetect->getStatusCode()
                            . ' / bounce: ' . $bounce->getAddressBounce()
                            . ' / from: ' . $bounce->getEmail()
                            . ' / to: ' . $bounce->getAddressTo()
                        );

                        $this->em->flush();

                        $this->em->clear(Bounce::class);
                    }

                    if ($test) {
                        throw new Exception('TEST');
                    }

                    $mailbox->deleteMail($mailId);

                    if ($b % 20 == 0) {
                        $mailbox->expungeDeletedMails();
                    }
                }

                $mailbox->expungeDeletedMails();
                $mailbox->setExpungeOnDisconnect(true);
                $mailbox->__destruct();

                $this->output?->writeln('<info>countMails: ' . $mailbox->countMails() . '</info>');
                $this->output?->writeln('<info>countMailErrors: ' . $nbMailError . '</info>');
                $this->output?->writeln('<success>--END--</success>');
                $this->output?->writeln('');
            }
        }

        return $b;
    }

    public function CwsReadAndClassifyReturns()
    {
        $mailFroms = $this->em->getRepository(MailFrom::class)->findAll();

//        /** @var MailFrom $mailFrom */
//        foreach ($mailFroms as $mailFrom) {
//            $mailbox = new Mailbox($mailFrom->getImapPath(),
//                $mailFrom->getLogin(),
//                $mailFrom->getPassword(),
//                false,
//                $mailFrom->getServerEncoding());


        $cwsDebug = new \Cws\CwsDebug();
        $cwsDebug->setDebugVerbose();
        $cwsDebug->setEchoMode();
        $cwsMbh = new \Cws\MailBounceHandler\Handler($cwsDebug);
// process mode
        $cwsMbh->setNeutralProcessMode(); // default
//$cwsMbh->setMoveProcessMode();
//$cwsMbh->setDeleteProcessMode();
        /*
         * Eml folder
         */
        if ($cwsMbh->openEmlFolder(__DIR__ . '/emls') === false) {
            $error = $cwsMbh->getError();

            return;
        }
        /*
         * Local mailbox
         */
        /*if ($cwsMbh->openImapLocal('/home/email/temp/mailbox') === false) {
            $error = $cwsMbh->getError();
            return;
        }*/
        /*
         * Remote mailbox
         */
        $cwsMbh->setImapMailboxService(); // default
        $cwsMbh->setMailboxHost('imap.gmail.com'); // default 'localhost'
        $cwsMbh->setMailboxPort(993); // default const MAILBOX_PORT_IMAP
        $cwsMbh->setMailboxUsername('emailing@fdmanagement.fr');
        $cwsMbh->setMailboxPassword('Fdm\'SuperAdmin');
//        $cwsMbh->setMailboxSecurity(CwsMailBounceHandler::MAILBOX_SECURITY_SSL); // default const MAILBOX_SECURITY_NOTLS
//        $cwsMbh->setMailboxCertValidate(); // default const MAILBOX_CERT_NOVALIDATE
//        $cwsMbh->setMailboxName('SPAM'); // default 'INBOX'
        if ($cwsMbh->openImapRemote() === false) {
            $error = $cwsMbh->getError();

            return;
        }
// process mails!
        $result = $cwsMbh->processMails();
        if (!$result instanceof \Cws\MailBounceHandler\Models\Result) {
            $error = $cwsMbh->getError();
        } else {
            // continue with Result
            $counter = $result->getCounter();
            echo '<h2>Counter</h2>';
            echo 'total : ' . $counter->getTotal() . '<br />';
            echo 'fetched : ' . $counter->getFetched() . '<br />';
            echo 'processed : ' . $counter->getProcessed() . '<br />';
            echo 'unprocessed : ' . $counter->getUnprocessed() . '<br />';
            echo 'deleted : ' . $counter->getDeleted() . '<br />';
            echo 'moved : ' . $counter->getMoved() . '<br />';
            $mails = $result->getMails();
            echo '<h2>Mails</h2>';
            foreach ($mails as $mail) {
                if (!$mail instanceof \Cws\MailBounceHandler\Models\Mail) {
                    continue;
                }
                echo '<h3>' . $mail->getToken() . '</h3>';
                echo 'subject : ' . $mail->getSubject() . '<br />';
                echo 'type : ' . $mail->getType() . '<br />';
                echo 'recipients :<br />';
                foreach ($mail->getRecipients() as $recipient) {
                    if (!$recipient instanceof \Cws\MailBounceHandler\Models\Recipient) {
                        continue;
                    }
                    echo '- ' . $recipient->getEmail() . '<br />';
                }
            }
        }
    }

}
