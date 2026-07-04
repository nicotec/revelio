<?php

namespace App\Command\Migration;

use AppBundle\Entity\EvConfig;
use Bo\AdminBundle\Entity\CatEvent;
use Bo\AdminBundle\Entity\EventDate;
use Bo\AdminBundle\Entity\RelEventDateInsti;
use DateTime;
use Doctrine\ORM\EntityManager;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\Email;
use Nicotec\EventBundle\Entity\EmailType;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\EventCat;
use Nicotec\EventBundle\Entity\EventGroup;
use Nicotec\EventBundle\Entity\EventLang;
use Nicotec\EventBundle\Entity\Inscription;
use Nicotec\EventBundle\Entity\Person;
use Nicotec\EventBundle\Entity\UserClub;
use Nicotec\EventBundle\Services\Directory;
use Nicotec\EventBundle\Util\InscriptionTypeEnum;
use Nicotec\ShareholderBundle\Entity\Analyst;
use Nicotec\ShareholderBundle\Entity\Investor;
use Nicotec\ShareholderBundle\Entity\Journalist;
use Nicotec\ShareholderBundle\Entity\Management;
use Nicotec\ShareholderBundle\Entity\Shareholder;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'mig:event')]
abstract class MigrationEventCommand extends Command
{
    use MigrationTrait;

    /** @var EntityManager $omOld */
    private $omOld;
    /** @var EntityManager $om */
    private $om;
    /** @var OutputInterface $output */
    private $output;

    public function __construct(private string          $cn,
                                private KernelInterface $kernel,
                                private ?Directory      $directory,
                                ManagerRegistry         $registry,
                                private string          $databaseIpOld
    )
    {
        ini_set('memory_limit', '10000M');
        ini_set('mysql.connect_timeout', '0');
        ini_set('max_execution_time', '0');

        $this->om = $registry->getManager();
        $this->omOld = $registry->getManager('old');
        $this->om->getConfiguration()->setSQLLogger(null);
        $this->omOld->getConfiguration()->setSQLLogger(null);

        parent::__construct();
    }

    protected function configure()
    {
        $this->setDescription('Crm mailbox');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->output = $output;
        $output->writeln('<info>' . $this->cn . '</info>');

        /** @var EvConfig $configOld */
        $configOld = $this->omOld->getRepository(EvConfig::class)->findOneBy([]);

        /** @var Config $config */
        $config = $this->om->getRepository(Config::class)->findOneBy([]);

        if (!$config && $configOld) {
            $config = new Config();
            $config->setIsJustificatoryRegistration($configOld->isJustifyingRegistration());
            $config->setIsAutoValidUserEventRegisterDefault($configOld->isAutomaticValidationRegistration());
            $config->setIsMemberCardToDoRegistration($configOld->isMemberCardToDoRegistration());
            $config->setNbActionMin($configOld->getNbActionMin());
            $config->setAddressFrom($configOld->getEmailFromClub());
            $config->setAddressReplyTo($configOld->getEmailFromClub());
            $config->setAddressAdmin($configOld->getEmailFromClub());
            $config->setLanguageDefault($configOld->getLocaleUserDefault());
            $config->setLanguagesAvailable(['en', 'fr', 'es', 'it', 'pt', 'de', 'nl', 'ja', 'zh', 'ar', 'ko']);
            $config->setPathChangePassword($configOld->getPathChangePassword());
            $config->setDomain($configOld->getDomain());
            $config->setDomainDev($configOld->getDomainDev());
            $config->setIsRecaptcha(true);
            $config->setRecaptchaKeyPublic('6LcuebwUAAAAAMl2AFAjo-QNbCpqIfr_ZWVPL5pj');
            $config->setRecaptchaKeySecret('6LcuebwUAAAAAL0QVoZHvmRwSTrZCC_Ci_yk1Lrk');

            $this->om->persist($config);
            $this->om->flush();
        }


        //EventCat-------------------------------------------------------------------------------------------------------
        $elOldsTab = $this->iniElements(CatEvent::class, EventCat::class, true);

        $this->output->writeln('<info>CatEvent::class: ' . count($elOldsTab) . '</info>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var EventCat $elNew */
            $elNew = $this->om->getRepository(EventCat::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var CatEvent $elOld */
                $elOld = $this->omOld->getRepository(CatEvent::class)->find($elOldTab['id']);

                $elNew = new EventCat();
                $elNew->setIdOld($elOld->getId());
                $elNew->setName($elOld->getNom());
                $elNew->setColor($elOld->getColor());

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }


//        if ($this->om->getRepository(EventCat::class)->count([]) === 0) {
//            $elNew = new EventCat();
//            $elNew->setName('default');
//            $elNew->setColor('#eeeeee');
//
//            $this->om->persist($elNew);
//            $this->om->flush();
//        }

//        //club
//        if (method_exists($shar, 'isNtEventClub')) {
//            if ($actionnaire->getIsClub()) {
//                $shar->setIsNtEventClub($actionnaire->getIsClub());
//                $shar->setNtEventNumber($actionnaire->getClubIdentifiant());
//                $shar->setNtEventDateInscription($actionnaire->getDateEntreeClub());
//
//                if ($actionnaire->getTypeMembre()) {
//                    $isActive = match ($actionnaire->getTypeMembre()->getId()) {
//                        1 => false,
//                        2 => false,
//                        3 => false,
//                        4 => true,
//                        5 => true,
//                    };
//
//                    $shar->setIsNtEventActive($isActive);
//
//                    if ($actionnaire->getTypeMembre()->getId() == 3) {
//                        $shar->setIsNtEventUnsubscribe(true);
//                    }
//
//                    $shar->setNtEventDateUnsubscribe(null);
//                }
//
//                $shar->setIsNtEventVip($actionnaire->getIsVip());
//                $shar->setNtEventPassword($actionnaire->getClubPassword());
//                $shar->setNtEventPasswordReminderExpire(null);
//                $shar->setNtEventPasswordReminderCode(null);
//                $shar->setIsNtEventNotProof($actionnaire->getIsJustificatif());
//            }
//        }

//        $shareholderTabs = $this->om->getRepository(Shareholder::class)
//            ->createQueryBuilder('a')
//            ->select('a.id')
//            ->andWhere('a.ntEventUserClub Is NOT NULL')
//            ->getQuery()
//            ->execute();
//
//        foreach ($shareholderTabs as $shareholderTab) {
//            /** @var Shareholder $shareholder */
//            $shareholder = $this->om->getRepository(EventGroup::class)
//                ->findOneBy(['idOld' => $shareholderTab['id']]);
//        }
//        die;

        $elements = $this->iniElements(EventDate::class, Event::class, false);

        /** @var EventDate[] $elements */
        foreach ($elements as $eventDate) {
            if ($eventDate->getEvent()) {
                $eventGroup = $this->om->getRepository(EventGroup::class)
                    ->findOneBy(['idOld' => $eventDate->getEvent()->getId()]);

                if (!$eventGroup) {
                    $eventGroup = new EventGroup();
                    $eventGroup->setIdOld($eventDate->getEvent()->getId());

                    if ($eventDate->getEvent()->getIsInscriptionDateUnique()) {
                        $eventGroup->setNbInscEventMax($eventDate->getEvent()->getIsInscriptionDateUnique());
                    }

                    $this->om->persist($eventGroup);
                }
            }

            $event = $this->om->getRepository(Event::class)->findOneBy(['idOld' => $eventDate->getId()]);

            if (!$event) {
                $event = new Event();
                $this->om->persist($event);

                $event->setIdOld($eventDate->getId());

                $event->setTitleForYou($eventDate->getIntitule());

                if ($eventDate->getImage()) {
                    $event->setImage($eventDate->getImage());

                    $fsOld = $this->getFsOldRacine() . '/public/event/image';
                    $fsFinal = $this->directory->getDirEvent($event);

                    $nameFile = $eventDate->getImage();

                    $fs = new Filesystem();
                    $fs->mkdir($fsFinal);
//
////                    system('rsync -avz -e ssh nicolas@92.222.150.52:/home/nicolas/d-fdm3/var/www/html/fdm3/public/uploads/' . $this->cn . ' /srv/api/rsync/');
                    if (!$fs->exists($fsFinal . '/' . $nameFile)) {
                        $this->output->writeln('<comment>---------------------------------------------------------------</comment>');
                        $this->output->writeln('<comment>-------$fsOld: ' . $fsOld . '/' . $nameFile . '</comment>');
                        $this->output->writeln('<comment>-------$fsFinal: ' . $fsFinal . '/' . $nameFile . '</comment>');
//
////                        $sr = system('rsync -avz --ignore-errors -e ssh nicolas@92.222.150.52:' . $fsOld . ' ' . $fsFinal);
                        $rsync = 'sshpass -p "jdgCy3EQW4rw7qCy3" rsync -avz --protect-args -e "ssh -o StrictHostKeyChecking=no -p 115" \'nicolas@'
                            . $this->databaseIpOld . ':' . $fsOld . '/' . $nameFile . '\' \'' . $fsFinal . '/' . $nameFile . '\'';

                        system($rsync);

                        $this->output->writeln('<comment>-------rsync: ' . $rsync . '</comment>');
                    }
//
//                    if ($fs->exists($fsFinal . $nameFile)) {
//                        $filenameCustom = ByteString::fromRandom(10);
//
//                        $this->output->writeln('<info>-------file OK: ' . $fsFinal . $nameFile . '</info>');
//
//                        if (!$fs->exists($fsFinal . $fa->getName())) {
//                            $fs->rename($fsFinal . $nameFile, $fsFinal . $filenameCustom);
//                        } else {
//                            $fs->remove($fsFinal . $nameFile);
//                        }
//                    } else {
//                        $this->output->writeln('<error>-------file KO: ' . $fsFinal . $nameFile . '</error>');
//
//                        continue;
//                    }
//
//                    $event->setImage($eventDate->getImage());
                }

                $event->setIsOnline($eventDate->getIsActive() ?? false);

                $event->setIsInscriptionActive($eventDate->getNbplaceOnline() > 0 ? true : false);

                if ($eventDate->getIsHiddenLinkInscription()) {
                    $event->setInscriptionType(InscriptionTypeEnum::Link->value);
                } else {
                    $event->setInscriptionType(InscriptionTypeEnum::Limit->value);
                }

                if ($eventDate->getNbplaceOnline()) {
                    $event->setNbInscriptionMax($eventDate->getNbplaceOnline());
                }

                if ($eventDate->getNbrPersonneMax()) {
                    $event->setNbPreInscriptionMax($eventDate->getNbrPersonneMax());
                }

                $event->setIsAutomaticValidatedInscription($eventDate->getIsAutomaticValidatedRegistration() ?? false);

//                $event->setIsHiddenLinkInscription( ?? false);
//                $event->setLinkInscriptionExternal($eventDate->xxxxxxx); //ok

                $event->setDateEventStart($this->getDateCorrect($eventDate->getDate()));
                $event->setDateEventEnd($this->getDateCorrect($eventDate->getDateFin()));

                $event->setDateInscriptionStart($this->getDateCorrect($eventDate->getDateDebutInscription()));
                $event->setDateInscriptionEnd($this->getDateCorrect($eventDate->getDateFinInscription()));

                if ($eventDate->getDate()) {
                    $created = $this->getDateCorrect($eventDate->getDate());
                } elseif ($eventDate->getDateDebutInscription()) {
                    $created = $this->getDateCorrect($eventDate->getDateDebutInscription());
                } elseif ($eventDate->getDateFinInscription()) {
                    $created = $this->getDateCorrect($eventDate->getDateFinInscription());
                } elseif ($eventDate->getDateFin()) {
                    $created = $this->getDateCorrect($eventDate->getDateFin());
                } else {
                    $created = new DateTime(20180101100000);
                }

                $event->setCountry($eventDate->getCountry());
                $event->setAddressStreet($eventDate->getAddress());
                $event->setCity($eventDate->getCity());
                $event->setZipcode($eventDate->getZipcode());

                if ($eventDate->getCatEvent()) {
                    $ce = $this->om->getRepository(EventCat::class)->findOneBy(['idOld' => $eventDate->getCatEvent()->getId()]);
                    $event->setEventCat($ce);
                }

                $event->setCreated($this->getDateCorrect($created));
                $event->setUpdated($this->getDateCorrect($created));

                if ($eventDate->getEvent()) {
                    $eventGroup = $this->om->getRepository(EventGroup::class)
                        ->findOneBy(['idOld' => $eventDate->getEvent()->getId()]);

                    if (!$eventGroup) {
                        $eventGroup = new EventGroup();
                        $eventGroup->setIdOld($eventDate->getEvent()->getId());
                        $eventGroup->setName($eventDate->getEvent()->getTitreInterne());
                        if ($eventDate->getEvent()->getIsInscriptionDateUnique()) {
                            $eventGroup->setNbInscEventMax(1);
                        } else {
                            $eventGroup->setNbInscEventMax(0);
                        }

                        $this->om->persist($eventGroup);
                    }

                    $event->setEventGroup($eventGroup);
                    $this->om->flush();
                }

                $eventLang = $this->om->getRepository(EventLang::class)->findOneBy(['idOld' => $eventDate->getId()]);

                if (!$eventLang) {
                    //document de l'événement dans un email -> interface loreal avec le pdf qui s'affiche quand on clique sur l'emailing
                    //$eventLangage->setLanguage(['cadre' => $element->getCadre()]);
                    if ($eventDate->getIntitule()) {
                        $eventLang = new EventLang();
                        $eventLang->setEvent($event);
                        $eventLang->setLanguage('fr');
                        $eventLang->setSubject($eventDate->getIntitule());
                        $event->setTitleForYou($eventDate->getIntitule());
                        $eventLang->setTextHtml($eventDate->getDescription());
                        $eventLang->setCreated($this->getDateCorrect($created));
                        $eventLang->setUpdated($this->getDateCorrect($created));
//                        $eventLang->setImage($eventDate->getImage());

                        $this->om->persist($eventLang);
                    }

                    if ($eventDate->getIntituleEn()) {
                        $eventLang = new EventLang();
                        $eventLang->setEvent($event);
                        $eventLang->setLanguage('en');
                        $eventLang->setSubject($eventDate->getIntituleEn());
                            $event->getTitleForYou() ?? $event->setTitleForYou($eventDate->getIntitule());
                        $eventLang->setTextHtml($eventDate->getDescriptionEn());
                        $eventLang->setCreated($this->getDateCorrect($created));
                        $eventLang->setUpdated($this->getDateCorrect($created));
//                        $eventLang->setImage($eventDate->getImage());

                        $this->om->persist($eventLang);
                    }

                    if ($eventDate->getIntituleNl()) {
                        $eventLang = new EventLang();
                        $eventLang->setEvent($event);
                        $eventLang->setLanguage('nl');
                        $eventLang->setSubject($eventDate->getIntituleNl());
                            $event->getTitleForYou() ?? $event->setTitleForYou($eventDate->getIntitule());
                        $eventLang->setTextHtml($eventDate->getDescriptionNl());
                        $eventLang->setCreated($this->getDateCorrect($created));
                        $eventLang->setUpdated($this->getDateCorrect($created));
//                        $eventLang->setImage($eventDate->getImage());

                        $this->om->persist($eventLang);
                    }
                }

                $this->om->flush();
            }

            $redis = $this->omOld->getRepository(RelEventDateInsti::class)->createQueryBuilder('a')
                ->andWhere('a.eventDate = :eventDate')
//                ->andWhere('a.actionnaire IS NOT NULL')
                ->orderBy('a.datePreinscription', 'asc')
                ->setParameters([
                    'eventDate' => $eventDate,
                ])
                ->getQuery()->execute();

            $a = 0;

//            die('---*************************---' . $eventDate->getId());

            /** @var RelEventDateInsti $redi */
            foreach ($redis as $redi) {
                $a++;

                /** @var Shareholder $shareholder */
                $shareholder = null;
                if ($redi->getActionnaire()) {
                    $classname = Shareholder::class;
                    $shareholder = $this->om->getRepository($classname)->findOneBy([
                        'idOld' => $redi->getActionnaire()->getId()
                    ]);
                }
                if ($redi->getInvestisseur()) {
                    $classname = Investor::class;
                    $shareholder = $this->om->getRepository($classname)->findOneBy([
                        'idOld' => $redi->getInvestisseur()->getId()
                    ]);
                }
                if ($redi->getAnalyste()) {
                    $classname = Analyst::class;
                    $shareholder = $this->om->getRepository($classname)->findOneBy([
                        'idOld' => $redi->getAnalyste()->getId()
                    ]);
                }
                if ($redi->getManagement()) {
                    $classname = Management::class;
                    $shareholder = $this->om->getRepository($classname)->findOneBy([
                        'idOld' => $redi->getManagement()->getId()
                    ]);
                }
                if ($redi->getJournaliste()) {
                    $classname = Journalist::class;
                    $shareholder = $this->om->getRepository($classname)->findOneBy([
                        'idOld' => $redi->getJournaliste()->getId()
                    ]);
                }


//                /** @var Shareholder $shareholder */
//                $shareholder = $this->om->getRepository(Shareholder::class)->findOneBy([
//                    'idOld' => $ppp->getId()
//                ]);

                if (!$shareholder) {
                    $inscription = new Inscription();
                    $this->om->persist($inscription);

                    $inscription->setEvent($event);
                    $inscription->setDateInscription($this->getDateCorrect($redi->getDatePreinscription()));
                    $inscription->setDateDecisionAdmin(null);

                    $inscription->setStatusInscription($redi->getStatut());
                    $inscription->setStatusConfirmation($redi->getStatutConf());
                    $inscription->setStatusAfter($redi->getStatutAfter());

                    $person = new Person();
                    $this->om->persist($person);

                    $person->setInscription($inscription);
                    $person->setIsPrincipal(true);
                    $person->setFirstname('*delete*');

                    $this->om->flush();

                    continue;
                }

//                $shareholderOld = $this->omOld->getRepository(Actionnaire::class)->findOneBy([
//                    'email' => $shareholder->getEmail()
//                ]);

                /** @var Inscription $inscription */
                $inscription = $this->om->getRepository(Inscription::class)->findOneBy([
                    'idOld' => $redi->getId()
                ]);

                if (!$inscription) {
                    $userClub = $this->om->getRepository(UserClub::class)->findOneBy(['email' => $shareholder->getEmail()]);

                    if (!$userClub /*= $shareholder->getNtEventUserClub()*/) {
                        $userClub = new UserClub();
                        $userClub->generateNumber();
//                        $userClub->setIsActive($shareholder->getIsClub());
//                        $userClub->setIsActive(($redi->getActionnaire()?->getTypeMembre()?->getId() === 4) ?? false);
//                        $userClub->setIsValid(($redi->getActionnaire()?->getTypeMembre()?->getId() === 4) ?? false);
                        $userClub->setIsActive(true);
                        $userClub->setIsValid(true);
                        $userClub->setEmail($shareholder->getEmail());
                        $userClub->setFirstname($shareholder->getFirstname());
                        $userClub->setLastname($shareholder->getLastname());
                        $userClub->setLanguage($shareholder->getLanguage());
                        $userClub->setDateInscription($this->getDateCorrect($redi->getDatePreinscription()));
                        $userClub->setMemories([
                            $classname . '|' . $shareholder->getId() => true
                        ]);
                        $userClub->setCreated($this->getDateCorrect($shareholder->getCreated()));
                        $userClub->setUpdated($this->getDateCorrect($shareholder->getUpdated()));

                        $this->om->persist($userClub);

//                        $shareholder->setNtEventUserClub($userClub);
//                        die('-----$shareholder--' . $shareholder->getIdOld());
                    }

                    $this->output->writeln('<info>RelEventDateInsti: ' . $redi->getId() . '</info>');

                    $inscription = new Inscription();
                    $this->om->persist($inscription);

//                    if (!$shareholder->getNtEventUserClub()->getDateInscription()) {
//                        $shareholder->getNtEventUserClub()
//                            ->setDateInscription($this->getDateCorrect($redi->getDatePreinscription()));
//                    }

                    $inscription->setUserClub($userClub);

                    $inscription->setEvent($event);
                    $inscription->setDateInscription($this->getDateCorrect($redi->getDatePreinscription()));
                    $inscription->setDateDecisionAdmin(null);

                    $inscription->setStatusInscription($redi->getStatut());
                    $inscription->setStatusConfirmation($redi->getStatutConf());
                    $inscription->setStatusAfter($redi->getStatutAfter());

                    if ($redi->getAccompagnant()) {
                        $person = new Person();
                        $this->om->persist($person);

                        $person->setInscription($inscription);
                        $person->setFirstname($redi->getAccompagnant());
                    }

                    $person = new Person();
                    $this->om->persist($person);

                    $person->setInscription($inscription);
                    $person->setIsPrincipal(true);
                    if (method_exists($shareholder, "getCivility")) {
                        $person->setCivility($shareholder->getCivility()?->getName());
                    }
                    $person->setFirstname($shareholder->getFirstname());
                    $person->setLastname($shareholder->getLastname());
                    $person->setEmail($shareholder->getEmail());
                    $person->setLanguage($shareholder->getLanguage());
                    $person->setPhone($shareholder->getPhone());
                    $person->setCity($shareholder->getAddressCity());
                    $person->setZipcode($shareholder->getAddressZipcode());
                    $person->setAddressStreet($shareholder->getAddressStreet());
                    $person->setAddressAdditional($shareholder->getAddressBuilding()
                        . ' ' . $shareholder->getAddressFloorDoor()
                        . ' ' . $shareholder->getAddressPlace());
                }
            }

//            if ($a > 100) {
//                $a = 0;
            $this->om->flush();

            $this->om->clear();
            $this->omOld->clear();
//            }
        }

        $this->om->flush();

        $this->om->clear();
        $this->omOld->clear();


        $elements = $this->iniElements(\Bo\AdminBundle\Entity\Email::class, Email::class, false);

        $slugOlds = [
            'club_inscription_online' => 'user_registration',
            'club_inscription_justificatif' => 'user_justificatory',
            'club_inscription_validation' => 'user_validation',
            'club_password_rappel' => 'user_password_reminder',
            '-----club_pre_inscription_evenement' => 'user_event_preregistration',
            'club_inscription_evenement' => 'user_event_registration',
            'club_confirmation_evenement' => 'user_event_confirmation',
        ];

        /** @var \Bo\AdminBundle\Entity\Email[] $elements */
        foreach ($elements as $element) {
            $email = $this->om->getRepository(Email::class)->findOneBy([
                'idOld' => $element->getId()
            ]);

            if (!$email) {
                if (isset($slugOlds[$element->getMnemonic()])) {
                    $emailType = new EmailType();
                    $emailType->setSlug($slugOlds[$element->getMnemonic()]);

                    $this->om->persist($emailType);

                    if ($element->getSujet()) {
                        $email = new Email();
                        $email->setIdOld($element->getId());
                        $email->setEmailType($emailType);
                        $email->setLanguage('fr');
                        $email->setSubject($element->getSujet());
                        $email->setWysiwygHtml($element->getCorp());
                        $email->setTextPlain($element->getCorpNohtml());

                        $this->om->persist($email);
                    }

                    if ($element->getSujetEn()) {
                        $email = new Email();
                        $email->setIdOld($element->getId());
                        $email->setEmailType($emailType);
                        $email->setLanguage('en');
                        $email->setSubject($element->getSujetEn());
                        $email->setWysiwygHtml($element->getCorpEn());
                        $email->setTextPlain($element->getCorpNohtmlEn());

                        $this->om->persist($email);
                    }

                    if ($element->getSujetNl()) {
                        $email = new Email();
                        $email->setIdOld($element->getId());
                        $email->setEmailType($emailType);
                        $email->setLanguage('nl');
                        $email->setSubject($element->getSujetNl());
                        $email->setWysiwygHtml($element->getCorpNl());
                        $email->setTextPlain($element->getCorpNohtmlNl());

                        $this->om->persist($email);
                    }

                    $this->om->flush();
                }
            }
        }

        foreach (EmailType::SLUGS as $SLUG) {
            $email = $this->om->getRepository(EmailType::class)->findOneBy([
                'slug' => $SLUG
            ]);

            if (!$email) {
                $emailType = new EmailType();
                $emailType->setSlug($SLUG);

                $this->om->persist($emailType);
                $this->om->flush();
            }
        }

        return 1;
    }

    public function getArrayEmails($text)
    {
        $results = [];

        if (!is_array($text)) {
            $emails = explode(';', $text);
        } else {
            $emails[] = $text;
        }

        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $results[] = $email;
            }
        }

        return $results;
    }
}
