<?php

namespace App\Command\Migration;

use App\Entity\User;
use Bo\AdminBundle\Entity\Actionnaire;
use Bo\AdminBundle\Entity\Analyste;
use Bo\AdminBundle\Entity\Civilite;
use Bo\AdminBundle\Entity\Contact;
use Bo\AdminBundle\Entity\Investisseur;
use Bo\AdminBundle\Entity\Journaliste;
use Bo\AdminBundle\Entity\SocieteGroup;
use Bo\AdminBundle\Entity\StatutActionnaire;
use Bo\AdminBundle\Entity\StatutJuridique;
use Bo\SuperBundle\Entity\Client;
use DateTime;
use Doctrine\ORM\EntityManager;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EventBundle\Entity\External\NtEventClubTrait;
use Nicotec\ShareholderBundle\Entity\Analyst;
use Nicotec\ShareholderBundle\Entity\Civility;
use Nicotec\ShareholderBundle\Entity\CivilityGroup;
use Nicotec\ShareholderBundle\Entity\ContactMessage;
use Nicotec\ShareholderBundle\Entity\Investor;
use Nicotec\ShareholderBundle\Entity\InvestorSociety;
use Nicotec\ShareholderBundle\Entity\Journalist;
use Nicotec\ShareholderBundle\Entity\Management;
use Nicotec\ShareholderBundle\Entity\Shareholder;
use Nicotec\ShareholderBundle\Entity\ShareholderCondition;
use Nicotec\ShareholderBundle\Entity\ShareholderLegal;
use Nicotec\ShareholderBundle\Entity\Tpi;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'mig:crm')]
abstract class MigrationCrmCommand extends Command
{
    use MigrationTrait;

    /** @var EntityManager $omOld */
    private $omOld;
    /** @var EntityManager $om */
    private $omConfig;
    /** @var EntityManager $omConfig */
    private $om;
    /** @var OutputInterface $output */
    private $output;

    public function __construct(private string $cn, ManagerRegistry $registry, private KernelInterface $kernel, private UserPasswordHasherInterface $passwordHasher)
    {
        ini_set('memory_limit', '10000M');
        ini_set('mysql.connect_timeout', '0');
        ini_set('max_execution_time', '0');

        $this->om = $registry->getManager();
        $this->omOld = $registry->getManager('old');
        $this->omConfig = $registry->getManager('config');
        $this->om->getConfiguration()->setSQLLogger(null);
        $this->omOld->getConfiguration()->setSQLLogger(null);
        $this->omConfig->getConfiguration()->setSQLLogger(null);

        parent::__construct();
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

    protected function configure()
    {
        $this->setDescription('crm');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->output = $output;
        $output->writeln('<info>' . $this->cn . '</info>');

        //user-------------------------------------------------------------------------------------------------------
        $clientOld = $this->omConfig->getRepository(Client::class)
            ->findOneBy(['slug' => $this->cn]);
        $oldUsers = $this->omConfig->getRepository(\Bo\SuperBundle\Entity\User::class)
            ->findBy(['client' => $clientOld]);
        $this->output->writeln('<info>User: ' . count($oldUsers) . '</info>');

        /** @var \Bo\SuperBundle\Entity\User[] $oldUsers */
        foreach ($oldUsers as $oldUser) {
            /** @var User $elNew */
            $elNew = $this->om->getRepository(User::class)->findOneBy(['email' => $oldUser->getEmail()]);
//            JDr7qHuLBWq2hiW
            if (!$elNew && $oldUser->getEmail()) {
                $elNew = new User();
                $this->om->persist($elNew);
            }

            $elNew->setIdOld($oldUser->getId());
            $elNew->setEmail($this->filterEmail($oldUser->getEmail()));
            $elNew->setPassword($oldUser->getPassword());
//                $elNew->setPasswordPlain($oldUser->getPassword()); @todo password club dans la table dans NtEvent
            $elNew->setFirstname($oldUser->getNom());
            $elNew->setLastname($oldUser->getPrenom());
            $elNew->setPhone($oldUser->getTelephone());
            $elNew->setIsEnabled($oldUser->getIsActive());
            $elNew->setIsExpired(false);
            $elNew->setIsDeleted(false);
            $elNew->setCreated($oldUser->getCreated());
            $elNew->setUpdated($oldUser->getUpdated());
            $elNew->setRoles([$oldUser->getRoles(true)->toArray()[0]->getRole()]);

//            var_dump($oldUser->getRoles(true)->toArray()[0]->getRole());
//            die;

            $this->om->flush();
        }

//        die;
//
//        $elNew = $this->om->getRepository(User::class)->findOneBy(['email' => 'supportfdm@fdmanagement.fr']);
//        if(){
//            $elNew = new User();
//
//        }

        //civility
        $cvgClub = $this->om->getRepository(CivilityGroup::class)->findOneBy(['name' => 'club']);
        if (!$cvgClub) {
            $cvgClub = new CivilityGroup();
            $cvgClub->setName('club');

            $this->om->persist($cvgClub);
            $this->om->flush();
        }

        //civility-------------------------------------------------------------------------------------------------------
        $elOldsTab = $this->iniElements(Civilite::class, Civility::class, true);

        $this->output->writeln('<info>Civilite: ' . count($elOldsTab) . '</info>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var Civility $elNew */
            $elNew = $this->om->getRepository(Civility::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var Civilite $elOld */
                $elOld = $this->omOld->getRepository(Civilite::class)->find($elOldTab['id']);

                $elNew = new Civility();
                $elNew->setIdOld($elOld->getId());
                $elNew->setName($elOld->getNom());

                if ($elOld->getIsClub()) {
                    $cvg = $this->om->getRepository(CivilityGroup::class)->findOneBy(['name' => 'club']);
                    $elNew->addCivilityGroup($cvg);
                }

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        //SocieteGroup-------------------------------------------------------------------------------------------------------
        $elOldsTab = $this->iniElements(SocieteGroup::class, InvestorSociety::class, true);

        $this->output->writeln('<info>SocieteGroup::class: ' . count($elOldsTab) . '</info>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var InvestorSociety $elNew */
            $elNew = $this->om->getRepository(InvestorSociety::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var SocieteGroup $elOld */
                $elOld = $this->omOld->getRepository(SocieteGroup::class)->find($elOldTab['id']);

                $elNew = new InvestorSociety();
                $elNew->setIdOld($elOld->getId());
                $elNew->setName($elOld->getNom());

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        //ShareholderCondition-------------------------------------------------------------------------------------------------------
        $elOldsTab = $this->iniElements(StatutActionnaire::class, ShareholderCondition::class, true);

        $this->output->writeln('<info>StatutActionnaire::class: ' . count($elOldsTab) . '</info>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var ShareholderCondition $elNew */
            $elNew = $this->om->getRepository(ShareholderCondition::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var StatutActionnaire $elOld */
                $elOld = $this->omOld->getRepository(StatutActionnaire::class)->find($elOldTab['id']);

                $elNew = new ShareholderCondition();
                $elNew->setIdOld($elOld->getId());
                $elNew->setName($elOld->getNom());

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        //ShareholderLegal-------------------------------------------------------------------------------------------------------
        $elOldsTab = $this->iniElements(StatutJuridique::class, ShareholderLegal::class, true);

        $this->output->writeln('<info>StatutJuridique::class: ' . count($elOldsTab) . '</info>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var ShareholderLegal $elNew */
            $elNew = $this->om->getRepository(ShareholderLegal::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var StatutJuridique $elOld */
                $elOld = $this->omOld->getRepository(StatutJuridique::class)->find($elOldTab['id']);

                $elNew = new ShareholderLegal();
                $elNew->setIdOld($elOld->getId());
                $elNew->setName($elOld->getNom());

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        $this->om->clear();

        //Crm
        $crmsClass = [
            [Analyste::class => Analyst::class],
            [Investisseur::class => Investor::class],
            [Journaliste::class => Journalist::class],
            [\Bo\AdminBundle\Entity\Management::class => Management::class],
            [Actionnaire::class => Shareholder::class],
//            [\Bo\AdminBundle\Entity\Tpi::class => Tpi::class],
        ];

        foreach ($crmsClass as $crmClass) {
            foreach ($crmClass as $classOld => $classNew) {

                $actionnaireOldsTab = $this->iniElements($classOld, $classNew, true);
//                /** @var Shareholder $last */
//                $last = $this->om->getRepository($classNew)->findOneBy([], ['idOld' => 'desc']);
//
//                $actionnaireOldsTab = [];
//                if ($last) {
//                    $actionnaireOldsTab = $this->omOld->getRepository($classOld)->createQueryBuilder('a')
//                        ->select('a.id')
//                        ->andWhere('a.id >= ' . $last->getIdOld())
//                        ->getQuery()->execute();
//                }

                $this->output->writeln('<fg=black;bg=cyan>CRM: ' . $classOld . ': ' . count($actionnaireOldsTab) . '</>');

                $a = 0;
                foreach ($actionnaireOldsTab as $actionnaireOldTab) {
//                    $this->output->writeln('<bg=yellow;options=bold>' . $actionnaireOldTab['id'] . '</>');
                    $a++;
                    /** @var Shareholder $shar */
                    $shar = $this->om->getRepository($classNew)->findOneBy(['idOld' => $actionnaireOldTab['id']]);

                    if ($shar) {
                        $this->output->writeln('<comment>' . $classNew . ': ' . $actionnaireOldTab['id'] . ' - ' . $a . '</comment>');
                        continue;
                    } else {
                        $this->resetClassMetadata($classNew);

                        /** @var Actionnaire|\Bo\AdminBundle\Entity\Tpi|Investisseur $actionnaire */
                        $actionnaire = $this->omOld->getRepository($classOld)->find($actionnaireOldTab['id']);

                        /** @var Shareholder|Tpi|Investor|NtEventClubTrait $shar */
                        $shar = new $classNew();
                        $shar->setIdOld($actionnaire->getId());
                        $shar->setFirstname($actionnaire->getNom());
                        $shar->setLastname($actionnaire->getPrenom());
                        $shar->setLanguage($actionnaire->getLanguage());
                        $shar->setPhone($actionnaire->getTelephone());
                        $shar->setSmartphone($actionnaire->getPortable());
                        $shar->setEmail($this->filterEmail($actionnaire->getEmail()));
                        $shar->setAddressStreet($actionnaire->getAdresse3());
                        $shar->setAddressBuilding($actionnaire->getAdresse3() === $actionnaire->getAdresse2() ? null : $actionnaire->getAdresse2());
                        $shar->setAddressFloorDoor($actionnaire->getAdresse3() === $actionnaire->getAdresse() ? null : $actionnaire->getAdresse());
                        $shar->setAddressPlace($actionnaire->getAdresse3() === $actionnaire->getAdresse4() ? null : $actionnaire->getAdresse4());
                        $shar->setAddressCity($actionnaire->getAdresse3() === $actionnaire->getVille() ? null : $actionnaire->getVille());
                        $shar->setAddressZipcode($actionnaire->getCodePostal());
                        $shar->setCountry($actionnaire->getCountry());

                        $shar->setNtEmIsEmailUnauthorized($actionnaire->getIsEmailNpai() ?? false);

                        $shar->setIsAddressPostalBounce($actionnaire->getIsNpai());
                        $shar->setIsAddressPostalUnsubscribe($actionnaire->getIsDesaboCourrier());


                        $bounce = $this->om->getRepository(Bounce::class)->findOneBy(['email' => $shar->getEmail()]);
                        $shar->setNtEmBounce($bounce);


                        if (method_exists($shar, 'setIsTrash')
                            && method_exists($actionnaire, 'getIsCorbeille')) {
                            $shar->setIsTrash($actionnaire->getIsCorbeille());
                        }

                        if (method_exists($shar, 'setYearOfBirth')) {
                            if ($actionnaire->getDateNaissance()) {
                                $date = new DateTime();
                                $date->setDate($actionnaire->getDateNaissance()->format('Y'), 0, 0);

                                $shar->setYearOfBirth($date);
                            }
                        }

//                        if (method_exists($shar, 'getNbBearerShares')) {
//                            die('****************************************');
//                        }

//                        die('---' . get_class($shar));

                        if (method_exists($shar, 'getNbBearerShares')) {
                            if ($actionnaire instanceof Actionnaire) {
                                $shar->setNbBearerShares($actionnaire->getNbActionPorteur());
                                $shar->setNbAdministeredRegisteredShares($actionnaire->getNbActionAdm());
                                $shar->setNbPureRegisteredShares($actionnaire->getNbActionPur());
//                                $shar->setNbTotalShares($actionnaire->getNbActionPorteur() + $actionnaire->getNbActionAdm() + $actionnaire->getNbActionPur());
                            }
                            if ($actionnaire instanceof \Bo\AdminBundle\Entity\Tpi) {
                                $shar->setNbBearerShares0($actionnaire->getNbActionPorteur());
                                $shar->setNbBearerShares1($actionnaire->getNbaction2());
                                $shar->setNbBearerShares2($actionnaire->getNbaction3());
                                $shar->setNbBearerShares3($actionnaire->getNbaction4());
                                $shar->setNbBearerShares4($actionnaire->getNbaction5());
                                //
                                $shar->setNbRegisteredShares0($actionnaire->getNbactionNom());
                                $shar->setNbRegisteredShares1($actionnaire->getNbactionNom2());
                                $shar->setNbRegisteredShares2($actionnaire->getNbactionNom3());
                                $shar->setNbRegisteredShares3($actionnaire->getNbactionNom4());
                                $shar->setNbRegisteredShares4($actionnaire->getNbactionNom5());
                            }
                        }

                        if (method_exists($shar, 'setFamily')) {
                            if ($actionnaire->getFoyer()) {
                                $sf = $this->om->getRepository(Shareholder::class)->findOneBy(['idOld' => $actionnaire->getFoyer()->getId()]);
                                $shar->setFamily($sf);
                            }

                            $shar->setSlugFamily($actionnaire->getIdentifiantFoyer());
                            $shar->setNbTotalFamilyShares($actionnaire->getNbActionFoyer());
                        }


                        if (method_exists($shar, 'setNumberClubOld')
                            && method_exists($actionnaire, 'getClubIdentifiant')) {
                            $shar->setNumberClubOld($actionnaire->getClubIdentifiant());
                        }

                        if (method_exists($shar, 'setCommentaire')) {
                            $shar->setComment($actionnaire->getCommentaire());
                        }

                        if (method_exists($shar, 'setIsEmployee')) {
                            $shar->setIsEmployee($actionnaire->getIsSalarie() ?? false);
                        }

                        if (method_exists($shar, 'setIsDeceased')) {
                            $shar->setIsDeceased($actionnaire->getIsDecede() ?? false);
                        }

                        if (method_exists($shar, 'setIsRegisteredShareholder')) {
                            $shar->setCcn($actionnaire->getCcn());
                            $shar->setIsRegisteredShareholder($actionnaire->getIsNominatif() ?? false);
                            $shar->setIsBearerShareholder($actionnaire->getIsPorteur() ?? false);
                        }

                        if (method_exists($shar, 'setIsEnterprise')) {
                            if ($actionnaire->getTypeInvest()) {
                                if ($actionnaire->getTypeInvest()->getId() == 1) {
                                    $shar->setIsEnterprise(true);
                                } else {
                                    $shar->setIsEnterprise(false);
                                }
                            } else {
                                $shar->setIsEnterprise(false);
                            }

                            if ($actionnaire->getSocieteGroup()) {
                                $is = $this->om->getRepository(InvestorSociety::class)->findOneBy(['idOld' => $actionnaire->getSocieteGroup()->getId()]);
                                $shar->setInvestorSociety($is);
                            }
                        }

                        if (method_exists($shar, 'getCivility')) {
                            if ($actionnaire->getCivilite()) {
                                $sa = $this->om->getRepository(Civility::class)->findOneBy(['idOld' => $actionnaire->getCivilite()->getId()]);
                                $shar->setCivility($sa);
                            }
                        }

                        if (method_exists($shar, 'getShareholderCondition')) {
                            if ($actionnaire->getStatutActionnaire()) {
                                $sa = $this->om->getRepository(ShareholderCondition::class)->findOneBy(['idOld' => $actionnaire->getStatutActionnaire()->getId()]);
                                $shar->setShareholderCondition($sa);
                            }
                        }

                        if (method_exists($shar, 'getShareholderLegal')) {
                            if ($actionnaire->getStatutJuridique()) {
                                $sl = $this->om->getRepository(ShareholderLegal::class)->findOneBy(['idOld' => $actionnaire->getStatutJuridique()->getId()]);
                                $shar->setShareholderLegal($sl);
                            }
                        }

                        //reseaux sociaux
                        if (method_exists($actionnaire, 'setLinkedin')) {
                            $shar->setLinkedin($actionnaire->getLinkedin() ?? null);
                        }
                        if (method_exists($actionnaire, 'setViadeo')) {
                            $shar->setViadeo($actionnaire->getViadeo() ?? null);
                        }
                        if (method_exists($actionnaire, 'setFacebook')) {
                            $shar->setFacebook($actionnaire->getFacebook() ?? null);
                        }
                        if (method_exists($actionnaire, 'setTwitter')) {
                            $shar->setTwitter($actionnaire->getTwitter() ?? null);
                        }

                        //club @todo line 394 MigrationEventCommand
//                        if (method_exists($shar, 'getNtEventUserClub')) {
//                            if (
//                                Actionnaire::class === $classOld && @$actionnaire->getIsClub() === true
//                                //|| method_exists($actionnaire, 'getClubIdentifiant')
//                            ) {
//                                //die('---'.$actionnaire->getId().'--'.$actionnaire->getIsClub());
//                                $userClub = new UserClub();
//                                $this->om->persist($userClub);
//
//                                if (method_exists($actionnaire, 'getClubIdentifiant') && $actionnaire->getClubIdentifiant()) {
//                                    $userClub->setMemberNumber($actionnaire->getClubIdentifiant());
//                                } else {
//                                    $userClub->generateNumber();
//                                }
//
//                                $userClub->setDateInscription($actionnaire->getDateEntreeClub());
//
//                                if ($actionnaire->getTypeMembre()) {
//                                    $isActive = match ($actionnaire->getTypeMembre()->getId()) {
//                                        1 => false,
//                                        2 => false,
//                                        3 => false,
//                                        4 => true,
//                                        5 => true,
//                                    };
//
//                                    $userClub->setIsActive($isActive);
//
//                                    if ($actionnaire->getTypeMembre()->getId() == 3) {
//                                        $userClub->setIsUnsubscribe(true);
//                                    }
//
//                                    $userClub->setDateUnsubscribe(null);
//                                }
//
//                                $userClub->setEmail($actionnaire->getEmail() ?? null);
//                                $userClub->setFirstname($actionnaire->getNom() ?? null);
//                                $userClub->setLastname($actionnaire->getPrenom() ?? null);
//                                $userClub->setLanguage($actionnaire->getLanguage() ?? null);
//                                $userClub->setIsVip($actionnaire->getIsVip() ?? false);
//                                $userClub->setPasswordPlain($actionnaire->getClubPassword());
//
//                                if ($actionnaire->getClubPassword()) {
//                                    $userClub->setPassword($this->passwordHasher->hashPassword(
//                                        $userClub,
//                                        $actionnaire->getClubPassword()
//                                    ));
//                                }
//
//                                $userClub->setPasswordReminderExpire(null);
//                                $userClub->setPasswordReminderCode(null);
//                                $userClub->setIsNotJustificatory($actionnaire->getIsJustificatif() ?? false);
//
//                                $shar->setNtEventUserClub($userClub);
//                            }
//                        }

                        $shar->setCreated($this->getDateCorrect($actionnaire->getCreated()));
                        $shar->setUpdated($this->getDateCorrect($actionnaire->getUpdated()));


//                        if (Tpi::class == $classNew) {
//                            /** @var $shar \Bo\AdminBundle\Entity\Tpi */
//
//                            $avd = $this->om->getRepository(ActionVolumeDate::class)->findOneBy([
//                                'idOld' => $shar->getId()
//                            ]);
//
//                            if (!$avd) {
//                                $avd = new ActionVolumeDate();
//                                $avd->setIdOld($shar->getId());
//                            }
//
//                            $av = new ActionVolume();
//                            $av->setActionVolumeDate($avd);
//                            $av->setIdOld($shar->getId());
//                            $av->setNbActionOther($shar->getId());
//
//                            $actionnaire->setNbaction2();
//                        }


                        $this->om->persist($shar);
                    }

                    if ($a >= 1000) {
                        $a = 0;

                        $this->output->writeln('<info>' . $classNew . ': ' . $actionnaireOldTab['id'] . '</info>');

                        $this->om->flush();

                        $this->om->clear();
                        $this->omOld->clear();

                        $this->output->writeln('<error>flush</error>');

                        //Empeche mysql de se désactiver
                        $this->om->getRepository($classNew)->findOneBy([]);
                    }
                }

                $this->om->flush();

                $this->om->clear();
                $this->omOld->clear();
            }
        }

        //HistoriqueContact-------------------------------------------------------------------------------------------------------
        $elOldsTab = $this->iniElements(Contact::class, ContactMessage::class, true);

        $this->output->writeln('<info>StatutActionnaire::class: ' . count($elOldsTab) . '</info>');

        foreach ($elOldsTab as $elOldTab) {
            /** @var ContactMessage $elNew */
            $elNew = $this->om->getRepository(ContactMessage::class)->findOneBy(['idOld' => $elOldTab['id']]);

            if (!$elNew) {
                /** @var Contact $elOld */
                $elOld = $this->omOld->getRepository(Contact::class)->find($elOldTab['id']);

                if (!$elOld->getActionnaire()) {
                    continue;
                }

                $elNew = new ContactMessage();
                $elNew->setIdOld($elOld->getId());
                $elNew->setShareholder($this->om->getRepository(Shareholder::class)->findOneBy(['idOld' => $elOld->getActionnaire()->getId()]));
                $elNew->setDateEntry($this->getDateCorrect($elOld->getDateCreation()));
                $elNew->setSubject($elOld->getObjet());
                $elNew->setResponseOne($elOld->getReponses());
                $elNew->setQuestion($elOld->getQuestions());
                $elNew->setComment($elOld->getCommentaire());
                $elNew->setDocumentsList($elOld->getDoc());
                $elNew->setIsClose($elOld->getIsClose());
                $elNew->setCreated($this->getDateCorrect($elOld->getCreated()));
                $elNew->setUpdated($this->getDateCorrect($elOld->getUpdated()));

                $this->om->persist($elNew);
                $this->om->flush();
            }
        }

        return 1;
    }

    public function filterEmail($email)
    {
        if ($email && strlen($email) > 0) {
            return strtolower(str_replace([',', ';', ' '], '', $email));
        }
    }
}
