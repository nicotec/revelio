<?php

namespace App\Command\Migration;

use Bo\AdminBundle\Entity\CarnetAdresse;
use Bo\AdminBundle\Entity\FetchCatEmailentrant;
use Bo\AdminBundle\Entity\Fetchmail;
use Bo\AdminBundle\Entity\FetchmailAccount;
use Bo\AdminBundle\Entity\FetchmailAttachments;
use Bo\AdminBundle\Entity\FetchmailModelReponse;
use Bo\AdminBundle\Entity\FetchmailReponse;
use Bo\AdminBundle\Entity\FetchmailSignature;
use Doctrine\ORM\EntityManager;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\MailboxBundle\Entity\Account;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Nicotec\MailboxBundle\Entity\Label;
use Nicotec\MailboxBundle\Entity\Model;
use Nicotec\MailboxBundle\Entity\Notebook;
use Nicotec\MailboxBundle\Entity\Signature;
use Nicotec\MailboxBundle\Manager\MailboxManager;
use Nicotec\MailboxBundle\Services\Directory;
use Nicotec\MailboxBundle\Services\ProtocolConnect\ImapProtocol;
use Nicotec\MailboxBundle\Services\ProtocolConnect\MicrosoftGraphApiProtocol;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\String\ByteString;

#[AsCommand(name: 'mig:mb')]
abstract class MigrationMailboxCommand extends Command
{
    use MigrationTrait;

    /** @var EntityManager $omOld */
    private $omOld;
    /** @var MailboxManager $om */
    private $om;
    /** @var OutputInterface $output */
    private $output;
    private $storage;

    public function __construct(private string          $cn,
                                private ManagerRegistry $registry,
                                private KernelInterface $kernel,
                                private ?Directory      $directory,
                                private string          $ntMailboxStorage,
                                private string          $databaseIpOld
    )
    {
        ini_set('memory_limit', '10000M');
        ini_set('mysql.connect_timeout', '0');
        ini_set('max_execution_time', '0');

        $this->storage = $ntMailboxStorage;

        $this->om = $registry->getManager();
        $this->omOld = $registry->getManager('old');
        $this->om->getConfiguration()->setSQLLogger(null);
        $this->omOld->getConfiguration()->setSQLLogger(null);

        parent::__construct();
    }

    protected function configure()
    {
        $this->setDescription('migration mailbox');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->output = $output;

        $cou

        $output->writeln('<comment>' . $this->cn . '</comment>');

        $labelColors = [
            'info', 'warning', 'danger', 'success', 'primary', 'secondary', 'info', 'warning', 'danger', 'success', 'primary', 'secondary',
            'info', 'warning', 'danger', 'success', 'primary', 'secondary', 'info', 'warning', 'danger', 'success', 'primary', 'secondary',
            'info', 'warning', 'danger', 'success', 'primary', 'secondary', 'info', 'warning', 'danger', 'success', 'primary', 'secondary',
        ];

        //        $this->resetClassMetadata('Campaign');
//        $cc = new Campaign();
////        $cc->setName('setName');
////        $cc->setDescription('setDescription');
//        $this->emEm->persist($cc);
//        $this->emEm->flush();


//        $this->omOld->getRepository(FetchmailAccount::class)->findAll();
//        die;

        //notebook
        $elOldsTab = $this->iniElements(CarnetAdresse::class, Notebook::class, true, false, 0);

        $this->output->writeln('<comment>CarnetAdresse: ' . count($elOldsTab) . '</comment>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var Notebook $elNew */
            $elNew = $this->om->getRepository(Notebook::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var CarnetAdresse $elOld */
                $elOld = $this->omOld->getRepository(CarnetAdresse::class)->find($elOldTab['id']);

                $elNew = new Notebook();
                $elNew->setIdOld($elOld->getId());
                $elNew->setAddress(strtolower($elOld->getEmail()));
                $elNew->setFirstname($elOld->getNom());
                $elNew->setLastname($elOld->getPrenom());
                $elNew->setJob($elOld->getFonction());

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        //Account
        $elOldsTab = $this->iniElements(FetchmailAccount::class, Account::class, true, false, 0);

        $this->output->writeln('<comment>FetchmailAccount: ' . count($elOldsTab) . '</comment>');

        foreach ($elOldsTab as $key => $elOldTab) {
            /** @var Account $elNew */
            $elNew = $this->om->getRepository(Account::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var FetchmailAccount $elOld */
                $elOld = $this->omOld->getRepository(FetchmailAccount::class)->find($elOldTab['id']);

                $elNew = new Account();
                $elNew->setIdOld($elOld->getId());
                $elNew->setAddress(strtolower($elOld->getEmail()));
                $elNew->setLogin($elOld->getEmailLogin());
                $elNew->setPassword($elOld->getEmailPassword());
                $elNew->setIsActive($elOld->getIsActive());
                $elNew->setColor($elOld->getColor() ?? '#bbbbbb');
                $elNew->setServerEncoding('UTF-8');
                $elNew->setCreated(date_create());
                $elNew->setUpdated(date_create());

                if ($elOld->getImapServer() === MicrosoftGraphApiProtocol::name()) {
                    $elNew
                        ->setConnectType(MicrosoftGraphApiProtocol::name())
                        ->setClientId('xxxx') //@todo: e1f4d817-c935-4c15-9598-0761e1b2fffe
                        ->setClientSecret('xxxx') //@todo: wZ77Q~4eHiyycg3A.eaRNHuYSSneGdPk4Nbju
                        ->setTenantId('xxxx'); //@todo: 34084e1d-440a-419d-a01f-11ac33abc3d5
                } else {
                    $elNew->setConnectType(ImapProtocol::name());
                    $elNew->setConnectSetup([
                        '{imap.gmail.com:993/imap/ssl/novalidate-cert}INBOX',
                    ]);
                }

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        //Model
        $modelOldsTab = $this->iniElements(FetchmailModelReponse::class, Model::class, true, false, 0);
        $this->output->writeln('<comment>FetchmailModelReponse: ' . count($modelOldsTab) . '</comment>');

        foreach ($modelOldsTab as $modelOldTab) {
            /** @var Model $accountOld */
            $model = $this->om->getRepository(Model::class)->findOneBy(['idOld' => $modelOldTab['id']]);

            if (!$model) {
                /** @var FetchmailModelReponse $modelOld */
                $modelOld = $this->omOld->getRepository(FetchmailModelReponse::class)->find($modelOldTab['id']);

                $model = new Model();
                $model->setIdOld($modelOld->getId());
                $model->setLanguage($modelOld->getLanguage() ?? 'fr');
                $model->setSubject($modelOld->getSujet());
                $model->setBodyHtml($modelOld->getMessage());

                $this->om->persist($model);
                $this->om->flush();
            }
        }


        //Signature
        $signatureOldsTab = $this->iniElements(FetchmailSignature::class, Signature::class, true, false, 0);
        $this->output->writeln('<comment>FetchmailSignature: ' . count($signatureOldsTab) . '</comment>');

        foreach ($signatureOldsTab as $signatureOldTab) {
            /** @var Signature $accountOld */
            $signature = $this->om->getRepository(Signature::class)->findOneBy(['idOld' => $signatureOldTab['id']]);

            if (!$signature) {
                /** @var FetchmailSignature $signatureOld */
                $signatureOld = $this->omOld->getRepository(FetchmailSignature::class)->find($signatureOldTab['id']);

                $account = $this->om->getRepository(Account::class)->findOneBy([]);

                $signature = new Signature();
                $signature->setAccount($account);
                $signature->setIdOld($signatureOld->getId());
                $signature->setLanguage('fr');
                $signature->setContent($signatureOld->getSignature());

                $this->om->persist($signature);
                $this->om->flush();
            }
        }

        $catOldsTab = $this->iniElements(FetchCatEmailentrant::class, Label::class, true, false, 0);
        $this->output->writeln('<comment>FetchCatEmailentrant: ' . count($catOldsTab) . '</comment>');

        foreach ($catOldsTab as $key => $catOldTab) {
            /** @var Account $accountOld */
            $label = $this->om->getRepository(Label::class)->findOneBy(['idOld' => $catOldTab['id']]);

            if (!$label) {
                /** @var FetchCatEmailentrant $labelOld */
                $labelOld = $this->omOld->getRepository(FetchCatEmailentrant::class)->find($catOldTab['id']);

                $label = new Label();
                $label->setIdOld($labelOld->getId());
                $label->setName($labelOld->getNom());
                $label->setColor($labelColors[$key + 1]);

                $this->om->persist($label);
                $this->om->flush();
            }
        }


        //email
        $emailOldsTab = $this->iniElements(Fetchmail::class, Email::class, true, false, 0, 0, [
            'isDeleted' => false
        ]);

        $this->output->writeln('<comment>' . count($emailOldsTab) . '</comment>');

        /** @var Fetchmail $emailOldsTab */
        foreach ($emailOldsTab as $emailOldTab) {
            $this->resetClassMetadata(Email::class);

            /** @var Email $email */
            $email = $this->om->getRepository(Email::class)->findOneBy(['idOld' => $emailOldTab['id']]);
            $this->output->writeln('<comment>emailId: ' . $emailOldTab['id'] . '</comment>');

            if (!$email) {
                /** @var Fetchmail $emailOld */
                $emailOld = $this->omOld->getRepository(Fetchmail::class)->find($emailOldTab['id']);

                if (!$emailOld->getFetchmailAccount()) {
                    continue;
                }

                if (!$emailOld->getDate() && !$emailOld->getDateAction()) {
                    continue;
                }

                if (strlen($emailOld->getFromaddress()) < 8 && !strlen($emailOld->getToaddress()) < 8) {
                    continue;
                }

                $elNew = null;
//                if (!$emailOld->getFetchmailAccount() && $emailOld->getIsBrouillon() === false) {
//                    $elNew = $this->om->getRepository(Account::class)
//                        ->findOneBy(['address' => $emailOld->getFromaddress()]);
//
//                    if (!$elNew) {
//                        continue;
//                    }
//                }

                if (!$emailOld->getFetchmailAccount() && $emailOld->getIsBrouillon()) {
                    $elNew = $this->om->getRepository(Account::class)
                        ->findOneBy([]);
                }

                if ($emailOld->getFetchmailAccount()) {
                    $elNew = $this->om->getRepository(Account::class)
                        ->findOneBy(['idOld' => $emailOld->getFetchmailAccount()->getId()]);
                }

                $catOld = null;
                if ($emailOld->getFetchCatEmailentrant()) {
                    /** @var Fetchmail $emailOld */
                    $catOld = $this->om->getRepository(Label::class)
                        ->findOneBy(['idOld' => $emailOld->getFetchCatEmailentrant()->getId()]);
                }

                /** @var Email $email */
                $email = new Email();
                $email->setIdOld($emailOld->getId());

                if (is_numeric($emailOld->getFw())) {
                    $emailFwd = $this->om->getRepository(Email::class)->findOneBy(['idOld' => $emailOld->getFw()]);
                    if ($emailFwd) {
                        $email->setEmailOrigin($emailFwd);
                        $email->setIsForward(true);
                        $email->setOriginIdOld($emailFwd->getIdOld());
                    }
                }

                if ($emailOld->getIsAnswered()) {
                    if (substr(strtolower($emailOld->getSubject()), 0, 4) === 're: '
//                        || substr(strtolower($emailOld->getSubject()), 0, 4) === 'tr: '
//                        || substr(strtolower($emailOld->getSubject()), 0, 5) === 'fwd: '
                    ) {

                        if (!$email->getEmailOrigin()) {
                            $this->output->writeln('<comment>$account->getAddress(): ' . $elNew->getAddress() . '</comment>');

                            if ($emailOld->getToaddress()) {
                                $emailFwd = $this->om->getRepository(Email::class)->createQueryBuilder('a')
                                    ->andWhere('a.account = :account')
                                    ->andWhere('a.subject = :subject')
                                    ->andWhere('a.fromAddress != :accountEmail')
                                    ->andWhere('a.toAddresses != :accountEmail')
                                    ->andWhere('a.fromAddress LIKE :fromAddress OR a.toAddresses LIKE :fromAddress')
                                    ->andWhere('a.created < :date')
                                    ->setParameters([
                                        'account' => $elNew,
                                        'subject' => substr($emailOld->getSubject(), 4),
                                        'accountEmail' => $elNew->getAddress(),
//                                    'fromAddress' => '%' . $emailOld->getToaddress()[0] . '%',
                                        'fromAddress' => '%' . $emailOld->getToaddress() . '%',
                                        'date' => $emailOld->getDateAction(),
                                    ])
                                    ->setMaxResults(1)
                                    ->orderBy('a.created', 'desc')
                                    ->getQuery()
                                    ->getOneOrNullResult();

                                if ($emailFwd) {
                                    $email->setEmailOrigin($emailFwd);
                                    $email->setOriginIdOld($emailFwd->getIdOld());
                                }
                            }
                        }
                    }

                    $email->setIsRead(true);
                    $email->setIsSent(true);

                    $email->setFromAddress($emailOld->getFromaddress());

                    $to1 = $this->getArrayEmails($emailOld->getToaddress());
                    $to2 = $this->getArrayEmails($emailOld->getBcc());
                    $to3 = $this->getArrayEmails($emailOld->getCc());

                    $tos = array_merge($to1, $to2, $to3);

                    if ($to1) {
                        $email->setToAddresses($to1);
                    }

                    if (!$to1 && $to2) {
                        $email->setToAddresses([$to2[0]]);
                    }

                    if (!$to1 && !$to2 && $to3) {
                        $email->setToAddresses([$to3[0]]);
                    }

                    if ($emailOld->getIsBrouillon() === false && $email->getToAddresses()) {
                        $email->setIsSend(true);
                        $email->setDateSend($emailOld->getDateAction());
                    }

                    $email->setUpdated($emailOld->getDateAction());
                    $email->setCreated($emailOld->getDateAction());
                } else {
                    $email->setFromAddress($emailOld->getFromaddress());
                    $email->setToAddresses([$emailOld->getFetchmailAccount()?->getEmail()]);

                    $dd1 = $emailOld->getDateAction();
                    if (!$dd1) {
                        $dd1 = $emailOld->getDate();
                    }

                    if ($emailOld->getIsSeen()) {
                        $email->setIsRead(true);
//                        $email->setDateRead($dd1);
                    }

                    $dd2 = $emailOld->getDate();
                    if (!$dd2) {
                        $dd2 = $emailOld->getDateAction();
                    }

                    $email->setDateReceived($dd2);
                    $email->setUpdated($dd2);
                    $email->setCreated($dd2);
                }

                $email->setAccount($elNew);

                $email->setIsDraft($emailOld->getIsBrouillon());

                if ($catOld) {
                    $email->addLabel($catOld);
                }
                $email->setSubject($emailOld->getSubject());
                $email->setHtmlBody($emailOld->getBodyHtml());

//                if ($emailOld->getBodyHtml() != $emailOld->getBody()) {
                $email->setTextBody($emailOld->getBody());
//                }

                $email->setBccs($this->getArrayEmails($emailOld->getBcc()));
                $email->setCcs($this->getArrayEmails($emailOld->getCc()));

//                if ($emailOld->getIsAnswered() && !$emailOld->getToaddress()) {
//                    $email->setIsSend(false);
//                } else {
//                    $email->setIsSend($emailOld->getIsAnswered());
//                }

                $email->setIsSpam($emailOld->getIsSpam());
                $email->setSpamInfos(explode(';', $emailOld->getSpamInfo()));
                $email->setIsImportant($emailOld->getIsFavorite());
                $email->setIsArchive($emailOld->getIsArchive());
                $email->setIsTrash($emailOld->getIsDeleted());

                $this->om->persist($email);
                $this->om->flush();

                /** @var FetchmailAttachments $fa */
                foreach ($emailOld->getFetchmailAttachmentss() as $fa) {
                    if (!$fa->getSize()) {
                        continue;
                    }

                    $this->output->writeln('<comment>emailAttachmentId: ' . $fa->getId() . '</comment>');

                    $fsOldRacine = $this->getFsOldRacine() . '/attachements/entrants/';
//                    $fsOldRacine = '/home/nicolas/fdm3_docker/var/www/html/fdm3/public/uploads/' . $this->cn . '/attachements/entrants/';
                    if (strstr($fa->getName(), '.') === false) {
                        $type = 10;
                        $fsOld = $fsOldRacine . $fa->getDirectory() . '/' . $fa->getName();

                        $nameFile = $fa->getName();
                    } else {
                        $type = 20;
                        $fsOld = $fsOldRacine . $fa->getDirectory();

                        $nameFile = $fa->getDirectory();
                    }

                    $fs = new Filesystem();

                    $fsFinal = $this->directory->getDirEmail($email) . '/';

                    $fs->mkdir($fsFinal);

//                    system('rsync -avz -e ssh nicolas@92.222.150.52:/home/nicolas/d-fdm3/var/www/html/fdm3/public/uploads/' . $this->cn . ' /srv/api/rsync/');
                    if (!$fs->exists($fsFinal . $nameFile)) {
                        $this->output->writeln('<comment>---------------------------------------------------------------</comment>');
                        $this->output->writeln('<comment>-------$file: ' . $fsOld . '</comment>');
                        $this->output->writeln('<comment>-------$file: ' . $fsFinal . '</comment>');

                        $rsync = 'sshpass -p "jdgCy3EQW4rw7qCy3" rsync -avz --protect-args -e "ssh -o StrictHostKeyChecking=no -p 115" \'nicolas@'
                            . $this->databaseIpOld . ':' . $fsOld . '\' \'' . $this->directory->getDirAttachments() . '/' . $fa->getDirectory() . '\'';
                        system($rsync);
//                        $this->output->writeln('<comment>-------rsync: ' . $rsync . '</comment>');
                    }

                    if ($fs->exists($fsFinal . $nameFile)) {
                        $filenameCustom = ByteString::fromRandom(10);

                        $this->output->writeln('<info>-------file OK: ' . $fsFinal . $nameFile . '</info>');

                        if (!$fs->exists($fsFinal . $fa->getName())) {
                            $fs->rename($fsFinal . $nameFile, $fsFinal . $filenameCustom);
                        } else {
                            $fs->remove($fsFinal . $nameFile);
                        }
                    } else {
                        $this->output->writeln('<error>-------file KO: ' . $fsFinal . $nameFile . '</error>');

                        continue;
                    }

//                    $finder = new Finder();
//                    $finder->in($fsFinal);
//                    $finder->name($fa->getDirectory());

//                    foreach ($finder->files() as $file) {

//                        $this->output->writeln('<comment>--------------$file' . $file->getFilename() . '</comment>');
//                    $this->output->writeln('<comment>-------$file: ' . $fsFinal . '</comment>');

                    $emailAttachement = $this->om->getRepository(EmailAttachment::class)->findOneBy(['idOld' => $fa->getId()]);

                    if (!$emailAttachement) {
                        $emailAttachement = new EmailAttachment();
                        $emailAttachement->setIdOld($fa->getId());
                        $emailAttachement->setEmail($email);
                        $emailAttachement->setName($fa->getName());
                        $emailAttachement->setNameDirectory($filenameCustom);
//                        $emailAttachement->setDir($fsFinal);
                        $emailAttachement->setExtension($fa->getSubtype());
                        $emailAttachement->setSize($fa->getSize());

                        $this->om->persist($emailAttachement);
                    }
                }

                $this->om->flush();

                $this->om->clear();
                $this->omOld->clear();
            }
        }

        /** @var FetchmailReponse $fr */
        foreach ($this->omOld->getRepository(FetchmailReponse::class)->findAll() as $fr) {
            if (!$fr->getFetchmail() || !$fr->getFetchmailResponse()) {
                continue;
            }

            /** @var Email $emailFwB */
            $emailFwB = $this->om->getRepository(Email::class)->findOneBy(['idOld' => $fr->getFetchmailResponse()->getId()]);

            if ($emailFwB) {
                if (!$emailFwB->getEmailOrigin()) {
                    $emailFwA = $this->om->getRepository(Email::class)->findOneBy(['idOld' => $fr->getFetchmail()->getId()]);
                    if ($emailFwA) {
                        $emailFwB->setEmailOrigin($emailFwA);
                        $emailFwB->setOriginIdOld($emailFwA->getIdOld());

                        $this->output->writeln('<comment>---FetchmailReponse: ' . $fr->getFetchmail()->getId()
                            . '>>' . $fr->getFetchmailResponse()->getId() . '----</comment>');
                    }
                }
            }
        }

        $this->om->flush();

        $this->om->clear();
        $this->omOld->clear();

        return 1;
    }

    public function getArrayEmails($text)
    {
        $emails = [];
        if (!is_array($text)) {
            $emails1 = explode(',', $text);
            $emails2 = explode(';', $text);
            $emails = array_merge($emails1, $emails2);
        } else {
            $emails[] = $text;
        }

        $iii = [];
        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $iii[$email] = true;
            }
        }

        $results = [];
        foreach ($iii as $index => $value) {
            if (filter_var($index, FILTER_VALIDATE_EMAIL)) {
                $results[] = ['address' => $index];
            }
        }

        return $results;
    }
}
