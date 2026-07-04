<?php

namespace App\Command\Migration;

use Bo\MailerBundle\Entity\Campagne;
use Bo\MailerBundle\Entity\Destinataire;
use Bo\MailerBundle\Entity\Domaine;
use Bo\MailerBundle\Entity\Lien;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignCategory;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\LinkClick;
use Nicotec\EmailingBundle\Entity\LinkType;
use Nicotec\EmailingBundle\Entity\MailFrom;
use Nicotec\EmailingBundle\Entity\Provider;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Entity\User;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;
use Nicotec\EmailingBundle\Util\CampaignStateEnum;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'mig:ems')]
abstract class MigrationEmailingServerCommand extends Command
{
    use MigrationTrait;

    const clientsConv = [
        10 => 'cnp',
        11 => 'demo',
        14 => 'interparfums',
        16 => 'loreal',
        23 => 'prospection',
        26 => 'schneider',
        28 => 'suez',
        29 => 'suezbe',
        30 => 'th38',
        31 => 'vallourec',
        35 => 'gecina',
        38 => 'valeo',
        39 => 'saintgobain',
        40 => 'adp',
        41 => 'boracay',
    ];

    const usersConv = [
        1 => 6,
        2 => 10,
        3 => 32,
        4 => 13,
//        5   => 35,
        6 => 14,
        7 => 16,
        8 => 17,
        9 => 18,
        10 => 26,
        11 => 27,
        12 => 28,
        13 => 29,
        14 => 30,
        15 => 31,
        16 => 37,
        17 => 1,
        18 => 23,
        19 => 39,
        20 => 38,
        21 => 40,
//        50  => 50,
        100 => 11,
    ];

    private $cn;
    /** @var EntityManager $omOld */
    private $omOld;
    /** @var EntityManager $om */
    private $om;
    /** @var DomHtmlAnalyse $htmlAnalyse */
    private $htmlAnalyse;
    /** @var OutputInterface $output */
    private $output;

    public function __construct(string $cn, ManagerRegistry $registry, ?DomHtmlAnalyse $htmlAnalyse)
    {
        ini_set('memory_limit', '10000M');
        ini_set('mysql.connect_timeout', '0');
        ini_set('max_execution_time', '0');

        $this->cn = $cn;
        $this->htmlAnalyse = $htmlAnalyse;

        $this->om = $registry->getManager();
        $this->omOld = $registry->getManager('mail');
        $this->om->getConfiguration()->setSQLLogger(null);
        $this->omOld->getConfiguration()->setSQLLogger(null);

        parent::__construct();
    }

    protected function configure()
    {
        $this->setDescription('migration emailing server');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->output = $output;

        $output->writeln('<info>' . $this->cn . '</info>');

        $clientName = $input->getOption('client');
        $clientOldId = array_search($clientName, self::clientsConv);

        /** @var User $userOld */
        $userOld = $this->omOld->getRepository(\Bo\MailerBundle\Entity\User::class)->findOneBy([
            'username' => $clientName,
        ]);

        //user----------------------------------------------------------------
        /** @var \App\Entity\User $userApp */
        $userApp = $this->om->getRepository(\App\Entity\User::class)->findOneBy(['email' => 'supportfdm@fdmanagement.fr']);

        if (!$userApp) {
            die('ERROR $userApp no exist');
        }

        $user = $this->om->getRepository(User::class)->findOneBy(['email' => $userApp->getUserIdentifier()]);

        if (!$user) {
            $user = $this->om->getRepository(User::class)->createUser($userApp);
        }

        $userGroup = $user->getUserGroup();

        //provider----------------------------------------------------------------
        /** @var User $user */

        $this->om->getRepository(Provider::class)->defaultValues();

        //mailFrom----------------------------------------------------------------
        $mailFrom = $this->om->getRepository(MailFrom::class)
            ->findOneBy(['email' => 'emailing-' . $clientName . '@fdmanagement.fr']);

        if (!$mailFrom) {
            /** @var \Bo\MailerBundle\Entity\MailFrom $mailFromOld */
            $mailFromOld = $this->omOld->getRepository(\Bo\MailerBundle\Entity\MailFrom::class)->findOneBy([
                'email' => 'emailing-' . $clientName . '@fdmanagement.fr'
            ]);

            /** @var MailFrom $mailFrom */
            $mailFrom = new MailFrom();
            $mailFrom->setUserGroup($userGroup);
            $mailFrom->setIdOld($mailFromOld->getId());
            $mailFrom->setServerEncoding($mailFromOld->getServerEncoding());
            $mailFrom->setEmail($mailFromOld->getEmail());
            $mailFrom->setImaps(['{imap.gmail.com:993/imap/ssl/novalidate-cert}' . $clientName]);
            $mailFrom->setLogin($mailFromOld->getLogin());
            $mailFrom->setPassword($mailFromOld->getPassword());
            $mailFrom->setCreated($this->getDateCorrect($mailFromOld->getCreated()));
            $mailFrom->setUpdated($this->getDateCorrect($mailFromOld->getUpdated()));

            $this->om->persist($mailFrom);
            $this->om->flush();
        }

        //CampaignCategory----------------------------------------------------------------
        $cc = $this->om->getRepository(CampaignCategory::class)->findOneBy(['name' => 'email']);

        if (!$cc) {
            /** @var CampaignCategory $cc */
            $cc = new CampaignCategory();
            $cc->setName('email');

            $this->om->persist($cc);
            $this->om->flush();
        }

        //domaine----------------------------------------------------------------
//        /** @var Domaine $element */
//        $bn = 'Domaine';
//        /** @var Domain $model */
//        $ne = 'Domain';
//        $elements = $this->iniElements($bn, $ne);

        $domainsOld = $this->omOld->getRepository(Domaine::class)
            ->findBy(['user' => $userOld]);

//        die('--' . count($domainsOld));

        /** @var Domaine $domainOld */
        foreach ($domainsOld as $domainOld) {
            $domain = $this->om->getRepository(Domain::class)->findOneBy(['idOld' => $domainOld->getId()]);

            if (!$domain) {
                /** @var Domain $domain */
                $domain = new Domain();
                $domain->setIdOld($domainOld->getId());
                $domain->setUserGroup($userGroup);
                $domain->setName($domainOld->getName());

                $domain->setEmailMarketingName($domainOld->isSmtpExterne() ? 'mailgun' : 'internal');

                $domain->setInternalSpf('include:emailing.fdmanagement.fr');
                $domain->setInternalDkimName(str_replace('._domainkey', '', $domainOld->getDkimName()));
                $domain->setInternalDkimPublic($domainOld->getDkimValueFile());
                $domain->setInternalDkimPrivate($domainOld->getDkimPrivateValueFile());
                $domain->setIsInternalSpfValid($domainOld->getIsValidSpf());
                $domain->setIsInternalDkimValid($domainOld->getIsValidDkim());
                $domain->setIsInternalDmarkValid(false);
//                $domain->setIsInternalValid(true);

                $domain->setEmailMarketingApiKey('c1dddc8e3dabbf935d19db2d8dd6ff8d-816b23ef-f60204cb');
                $domain->setEmailMarketingSmtpUsername($domainOld->getSmtpUsername());
                $domain->setEmailMarketingSmtpPassword($domainOld->getSmtpPassword());
                $domain->setEmailMarketingSmtpPort($domainOld->getSmtpPort());
                $domain->setIsEmailMarketingSpfValid($domainOld->getIsValidSpf());
                $domain->setIsEmailMarketingDkimValid($domainOld->getIsValidDkim());
                $domain->setIsEmailMarketingDmarkValid(false);
                $domain->setIsEmailMarketingValid(true);

                //'emailing.fdmanagement.fr'
                $this->om->persist($domain);
                $this->om->flush();
            }
        }

//        $this->emMail->clear();
//        $this->emEm->clear();


        //LinkType--------------------------------------------------------
//        $types = [
//            1   => 'preview',
//            2   => 'unsubscribe',
//            3   => 'link',
//            4   => 'replace',
//            5   => 'mailto',
//            6   => 'null',
//            100 => 'error',
//        ];
//
//        $this->resetClassMetadata('LinkType');
//
//        foreach ($types as $id => $typeName) {
//            $linkTypeExist = $this->emEm->find('NicotecEmailingBundle:LinkType', $id);
//
//            if (!$linkTypeExist) {
//                /** @var LinkType $linkType */
//                $linkType = $this->emEm->createModel('NicotecEmailingBundle:LinkType');
//                $linkType->setId($id);
//                $linkType->setName($typeName);
//                $linkType->setIsLock(true);
//                $linkType->setCreated(new DateTime());
//                $linkType->setUpdated(new DateTime());
//
//                $this->emEm->persist($linkType);
//                $this->emEm->flush();
//                $this->emEm->detach($linkType);
//            }
//        }
//
//        $this->emMail->clear();
//        $this->emEm->clear();


        $this->output->writeln('<info>----------------Campaign----------------</info>');

        //domaine----------------------------------------------------------------
        $campagneOlds = $this->iniElements(Campagne::class, Campaign::class, true, false, 0, 0,
            ['client' => $clientOldId], ['user' => $user]);


//        die('*************'.count($campagneOlds));

//        $max = $this->om->getRepository(Campaign::class)->findOneBy([], ['idOld' => 'desc']);
//
//        $campagneOlds = $this->emMail->getRepository(Campagne::class)->createQueryBuilder('a')
//            ->select('a.id')
//            ->andWhere('a.client = :client')
//            ->andWhere('a.idOld >= :idOld')
//            ->setParameter('client', $clientOldId)
//            ->setParameter('idOld', $max->getId())
//            ->getQuery()->execute();

//        die('---' . count($campagneOlds));
        //-----------------------
//        $campagneOlds = [];
//        $key = $this->getUpdateId($bn, $ne);

//        $this->output->writeln('-------$key: ' . $key);
//        die;

//        if (is_numeric($key)) {
//            $this->resetClassMetadata($ne);
//
//            $campagneOlds = $this->emMail->getRepository('BoMailerBundle:' . $bn)->createQueryBuilder('a');
//            $campagneOlds->where('a.client = ' . $clientOldId);
//            $campagneOlds->orderBy('a.id', 'asc');
//            $campagneOlds->select('a.id');
//            $campagneOlds = $campagneOlds->getQuery()->execute();
//        }
        //-----------------------

        $this->output->writeln('<info>' . count($campagneOlds) . '</info>');

        $replaceOrigin = [
            '{viewlink}',
            '{unreglink}',
            '{civilite}	',
            '{nom}',
            '{prenom}',
            '{langue}',
            '{email}',
            '{identifiant}',
        ];

        $replaceNew = [
            '{{' . LinkType::CODE_PREVIEW . '}}',
            '{{' . LinkType::CODE_UNSUBSCRIBE . '}}',
            '{{recipient.civility}}',
            '{{recipient.firstname}}',
            '{{recipient.lastname}}',
            '{{recipient.language}}',
            '{{recipient.email}}',
            '#',
        ];

        foreach ($campagneOlds as $campagneOld) {
            $this->resetClassMetadata(Campaign::class);
            $this->resetClassMetadata(CampaignLang::class);
            $this->resetClassMetadata(Recipient::class);
            $this->resetClassMetadata(LinkCampaignLang::class);
            $this->resetClassMetadata(LinkClick::class);
            $this->resetClassMetadata(LinkType::class);

            /** @var Campaign $campaign */
            $campaign = $this->om->getRepository(Campaign::class)->findOneBy(['idOld' => $campagneOld['id']]);

            if ($campaign) {
                $recipientCount = $this->om->getRepository(Recipient::class)
                    ->createQueryBuilder('a')
                    ->select('COUNT(a.id)')
                    ->andWhere('a.campaign = :campaign')
                    ->setParameter('campaign', $campaign)
                    ->getQuery()
                    ->getSingleScalarResult();

                if ($campaign->getCountAddress() != $recipientCount) {
                    $this->output->writeln('<error>-----Campaign--COUNT: ' . $campaign->getIdOld() . '--delete ' . $campaign->getCountAddress() . '!=' . $recipientCount . '</error>');

                    $this->om->remove($campaign);
                    $this->om->flush();

                    $campaign = null;
                }
            }

            if (!$campaign) {
                $this->output->writeln('<info>Campaign: ' . $campagneOld['id'] . '</info>');

                $cc = $this->om->getRepository(CampaignCategory::class)
                    ->findOneBy(['name' => 'email']);

                //ini----------------------------------------------------------------
                $mailFrom = $this->om->getRepository(MailFrom::class)->findOneBy(['email' => 'emailing-' . $clientName . '@fdmanagement.fr']);

                /** @var \App\Entity\User $userCrm */
                $userCrm = $this->om->getRepository(\App\Entity\User::class)->findOneBy([]);
                /** @var User $user */
                $user = $this->om->getRepository(User::class)->findOneBy(['email' => 'supportfdm@fdmanagement.fr']);
//                $user->getUserGroup()->setCompanyName($user->getUserGroup()->getCompanyName());
                //ini----------------------------------------------------------------

                /** @var Campagne $campagneOld */
                $campagneOld = $this->omOld->find(Campagne::class, $campagneOld['id']);

                $domain = $this->om->getRepository(Domain::class)
                    ->findOneBy([], ['idOld' => 'desc']);

                $campaign = new Campaign();
                $campaign->setUser($user);
                $campaign->setIdOld($campagneOld->getId());
                $campaign->setCampaignCategory($cc);
                $campaign->setDomain($domain);
                $campaign->setMailFrom($mailFrom);
                $campaign->setFromAddress($campagneOld->getEmail());
                $campaign->setCountAddress($campagneOld->getNbrMail());
                $campaign->setIsTest($campagneOld->getIsTest());
                $campaign->setIsValidForSent(true);
                $campaign->setState(CampaignStateEnum::HAS_BEEN_SENT->value);
//                $campaign->setIsPause($campagneOld->getIsPause());
                $campaign->setIsTrash($campagneOld->getIsCorbeille());
//                $campaign->setIsFinish($campagneOld->getIsTraiter());
                $campaign->setDateSubmit($campagneOld->getDateEnvoie());
                $campaign->setIsTest($campagneOld->getIsTest());
//                $campaign->setLinkGifOpen($campagneOld->getHrefGifOpen());
//                $campaign->setLinkPrefix($campagneOld->getHrefPrefixe());
                $campaign->setCreated($this->getDateCorrect($campagneOld->getCreated()));
                $campaign->setUpdated($this->getDateCorrect($campagneOld->getUpdated()));
//                $campaign->setEncryptionKey($campagneOld->getCrypter());

//                if ($campagneOld->getClient()) {
//                    /** @var Client $client */
//                    $client = $emConfig->getRepository('BoSuperBundle:Client')->find($campagneOld->getClient());
//
//                    if ($client) {
//                        $slug = $client->getSlug();
//
//                        $user = $this->emEm->getRepository('NicotecEmailingBundle:User')
//                            ->findOneBy(['username' => $slug]);
//                        if ($user) {
//                            $campaign->setUser($user);
//                        } else {
//                            throw new \Exception('Pas de client pour la campagne: ' . $campagneOld->getId() . '--' . $campagneOld->getClient());
//                        }
//                    }
//                }

                $this->om->persist($campaign);
//                $this->emEm->flush();

                //CampaignLang--------------------------------------------------------
                $sujet = $campagneOld->getSujet() ? $campagneOld->getSujet() : '-';
                $body = $campagneOld->getBody() ? $campagneOld->getBody() : '-';
                $bodyNoHtml = $campagneOld->getBodyNoHtml() ? $campagneOld->getBodyNoHtml() : '-';

                foreach ($replaceOrigin as $key => $term) {
                    $sujet = str_replace($term, $replaceNew[$key], $sujet);
                    $body = str_replace($term, $replaceNew[$key], $body);
                    $bodyNoHtml = str_replace($term, $replaceNew[$key], $bodyNoHtml);
                }

//                if (mb_detect_encoding($body) == 'ASCII') {
//                    mb_convert_encoding($body, 'UTF-8');
//                    die;
//                }
//
//                if (mb_detect_encoding($bodyNoHtml) == 'ASCII') {
//                    mb_convert_encoding($bodyNoHtml, 'UTF-8');
//                    die;
//                }

//                $ce = $this->emEm->find(CampaignLang::class, $campagneOld->getId());
                $ce = $this->om->getRepository(CampaignLang::class)->findOneBy(['idOld' => $campagneOld->getId()]);

                if (!$ce) {
                    if (is_array($campagneOld->getSerializeInfos())) {
                        $bddIdentities = unserialize($campagneOld->getSerializeInfos());
                    } else {
                        $bddIdentities = [];
                    }

                    /** @var CampaignLang $ce */
                    $ce = new CampaignLang();
                    $ce->setIdOld($campagneOld->getId());
                    $ce->setCampaign($campaign);
//                    $ce->setFromAddress($campagneOld->getEmail());
                    $ce->setSubject($sujet);
//                    $ce->setTextHtml($body);
                    $ce->setTextHtmlOrigin($body);
//                    $ce->setTextPlain($bodyNoHtml);
                    $ce->setTextPlainOrigin($bodyNoHtml);
                    $ce->setInfos($bddIdentities);
                    $ce->setLanguage('fr');
                    $ce->setIsLanguageDefault(true);
                    $ce->setCreated($this->getDateCorrect($campagneOld->getCreated()));
                    $ce->setUpdated($this->getDateCorrect($campagneOld->getUpdated()));

                    $this->om->persist($ce);

                    $this->output->writeln('<info>-----CampaignLang: ' . $campagneOld->getId() . '</info>');
//                    $this->emEm->flush();

//                    $this->htmlAnalyse->ini($ce); DomDocument impossible à utiliser
                }

                $linkType = $this->om->getRepository(LinkType::class)
                    ->findOneBy(['code' => LinkType::CODE_LINK]);

                /** @var Lien $lien */
                $num = 0;
                foreach ($campagneOld->getLiens() as $lien) {
                    $num++;

                    if ($lien->getType()) {
                        if ($lien->getType() === 1) {
                            $linkType = $this->om->getRepository(LinkType::class)
                                ->findOneBy(['code' => LinkType::CODE_PREVIEW]);
                        } elseif ($lien->getType() === 2) {
                            $linkType = $this->om->getRepository(LinkType::class)
                                ->findOneBy(['code' => LinkType::CODE_UNSUBSCRIBE]);
                        }
                    }

                    $linkCampaignLang = $this->om->getRepository(LinkCampaignLang::class)
                        ->findOneBy(['idOld' => $lien->getId()]);

                    if (!$linkCampaignLang) {
                        $linkCampaignLang = new LinkCampaignLang();
                        $linkCampaignLang->setIdOld($lien->getId());
                        $linkCampaignLang->setCampaignLang($ce);
                        $linkCampaignLang->setLinkType($linkType);
                        $linkCampaignLang->setNum($num);
                        $linkCampaignLang->setUrlOrigin($lien->getUrl());
                        $linkCampaignLang->setCreated(date_create());

                        $this->output->writeln('<info>-----LinkCampaignLang: ' . $lien->getId() . '</info>');

                        $this->om->persist($linkCampaignLang);
                    }
                }

                $this->om->flush();

                $campaignId = $campaign->getId();

                //Destinataire--------------------------------------------------------
                $limit = 1000;

                /** @var Destinataire $destinataire */
                $queryBuilder = $this->omOld->getRepository(Destinataire::class)
                    ->createQueryBuilder('a')
                    ->select('a, lts, lcs')
                    ->leftJoin('a.lienTracks', 'lts')
                    ->leftJoin('lts.lienConsultations', 'lcs')
                    ->andWhere('a.campagne = :campaign')
                    ->setParameter('campaign', $campagneOld)
                    ->setMaxResults($limit);

                $paginator = new Paginator($queryBuilder->setFirstResult(1), false);

                $nbPage = ceil(count($paginator) / $limit);
                for ($i = 1; $i <= $nbPage; $i++) {
                    $destinataireTabs = $queryBuilder
                        ->setFirstResult(($limit * $i) - $limit)
                        ->getQuery()
                        ->execute();

                    $this->output->writeln('<info>+++' . $i . '/' . $nbPage . '/' . count($paginator) . '</info>');

                    foreach ($destinataireTabs as $destinataire) {
                        /** @var Recipient $recipient */
                        $recipient = $this->om->getRepository(Recipient::class)
                            ->findOneBy(['idOld' => $destinataire->getId()]);

                        if (!$recipient) {
                            if (is_array($destinataire->getInfo())) {
                                $bddIdentities = $destinataire->getInfo();
                            }

                            $recipient = new Recipient();
                            $recipient->setIdOld($destinataire->getId());
                            $recipient->setCampaign($campaign);
                            $recipient->setEmail($destinataire->getEmail());

                            $recipient->setBddIdentities($bddIdentities);
                            $recipient->setDateSend($destinataire->getDateEnvoie());
//                    $r->setIsBounce($destinataire->getIsBounce());
//                    $r->setBounceStatusCode($destinataire->getStatusCode());
//                    $r->setIsBounceEmailStandby($destinataire->getIsBounceEmailStandby());
//                    $r->setBounceTxt($destinataire->getBounceTxt());
//                    $r->setBounceDateReceived($destinataire->getBounceDateReceived());
                            $recipient->setIsRead($destinataire->getIsLu());
                            $recipient->setDateRead($destinataire->getDateLu());
                            $recipient->setIsSend($destinataire->getIsEffectue());
                            $recipient->setDateSend($destinataire->getDateEnvoie());
                            $recipient->setCreated($this->getDateCorrect($destinataire->getCreated()));
                            $recipient->setUpdated($this->getDateCorrect($destinataire->getUpdated()));

                            $this->om->persist($recipient);
//                            $this->om->flush();

//                            /** @var Shareholder $shar */
//                            $shar = $this->om->getRepository(Shareholder::class)->findOneBy(['email' => trim(strtolower($destinataire->getEmail()))]);
//                            if ($shar) {
//                                $recipient->setModelName(Shareholder::class);
//                                $recipient->setModelId($shar->getId());
//                                $recipient->setFirstname($shar->getFirstname());
//                                $recipient->setLastname($shar->getLastname());
//                                $recipient->setLanguage($shar->getLanguage());
//                            } else {
//                                /** @var Journalist $shar */
//                                $shar = $this->om->getRepository(Journalist::class)->findOneBy(['email' => trim(strtolower($destinataire->getEmail()))]);
//                                if ($shar) {
//                                    $recipient->setModelName(Journalist::class);
//                                    $recipient->setModelId($shar->getId());
//                                    $recipient->setFirstname($shar->getFirstname());
//                                    $recipient->setLastname($shar->getLastname());
//                                    $recipient->setLanguage($shar->getLanguage());
//                                } else {
//                                    /** @var Management $shar */
//                                    $shar = $this->om->getRepository(Management::class)->findOneBy(['email' => trim(strtolower($destinataire->getEmail()))]);
//                                    if ($shar) {
//                                        $recipient->setModelName(Management::class);
//                                        $recipient->setModelId($shar->getId());
//                                        $recipient->setFirstname($shar->getFirstname());
//                                        $recipient->setLastname($shar->getLastname());
//                                        $recipient->setLanguage($shar->getLanguage());
//                                    }
//                                }
//                            }

                            //LinkClick----------------------------------------------------------------

//                            /** @var LienTrack $lienTrack */
//                            $lienTracks = $this->omOld->getRepository(LienTrack::class)->createQueryBuilder('a')
//                                ->andWhere('a.destinataire = :destinataire')
//                                ->andWhere('a.lienConsultations IS NOT NULL')
//                                ->setParameters([
//                                    'destinataire' => $destinataire,
//                                ])
//                                ->getQuery()->execute();
//                            $lienTracks = $this->omOld->getRepository(LienConsultation::class)->createQueryBuilder('a')
//                                ->leftJoin('a.lienTrack', 'lt')
//                                ->andWhere('lt.destinataire = :destinataire')
//                                ->setParameters([
//                                    'destinataire' => $destinataire,
//                                ])
//                                ->getQuery()->execute();

//                            $this->output->writeln('<comment>getLienTracks: ' . $destinataire->getId()
//                                . ' -- count: ' . count($destinataire->getLienTracks()) . '</comment>');

                            foreach ($destinataire->getLienTracks() as $lienTrack) {
                                $a = 0;

                                foreach ($lienTrack->getLienConsultations() as $lcOld) {
                                    $exist = $this->om->getRepository(LinkClick::class)
                                        ->findOneBy(['idOld' => $lcOld->getId()]);

                                    if (!$exist) {
                                        $a++;
                                        $lien = $lienTrack->getLien();

                                        if ($lien) {
                                            $linkCampaignLang = $this->om->getRepository(LinkCampaignLang::class)
                                                ->findOneBy(['idOld' => $lien->getId()]);

                                            if ($linkCampaignLang) {
                                                $this->output->writeln('<comment>LinkClick: ' . $lcOld->getId() . '</comment>');

                                                $lc = new LinkClick();
                                                $lc->setIdOld($lcOld->getId());
                                                $lc->setLinkCampaignLang($linkCampaignLang);
                                                $lc->setRecipient($recipient);
                                                $lc->setCreated($this->getDateCorrect($lcOld->getDateConsultation()));

                                                $this->om->persist($lc);
                                            } else {
                                                $this->output->writeln('<error>LinkCampaignLang: ' . $lien->getId() . ' / CampagneId: ' . $lien->getCampagne()->getId() . '</error>');
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    $this->output->writeln('<error>Recipient: FLUSH: ' . $destinataire->getId() . '</error>');

                    $this->om->flush();

                    $this->om->clear();
                    $this->omOld->clear();

                    $campaign = $this->om->getRepository(Campaign::class)->find($campaignId);
                }

                $this->om->flush();
            }
        }

//        die('*****');

//        //LinkClick----------------------------------------------------------------
//        /** @var LienConsultation[] $lcOlds */
//        $lcOldTabs = $this->iniElements(LienConsultation::class, LinkClick::class, true);
//
//        $a = 0;
//        foreach ($lcOldTabs as $lcOldTab) {
//            $lcOld = $this->emMail->getRepository(LienConsultation::class)
//                ->find($lcOldTab['id']);
//
//            $exist = $this->om->getRepository(LinkClick::class)
//                ->findOneBy(['idOld' => $lcOld->getId()]);
//
//            if (!$exist) {
//                $a++;
//                /** @var LienTrack $lt */
//                $lt = $lcOld->getLienTrack();
//
//                $lien = $lt->getLien();
//                $destinataire = $lt->getDestinataire();
//
//                if ($destinataire && $lien) {
//                    $recipient = $this->om->getRepository(Recipient::class)
//                        ->findOneBy(['idOld' => $destinataire->getId()]);
//
//                    $linkCampaignLang = $this->om->getRepository(LinkCampaignLang::class)
//                        ->findOneBy(['idOld' => $lien->getId()]);
//
//                    if ($linkCampaignLang) {
//                        $this->output->writeln('<comment>LinkCampaignLang: ' . $lien->getId() . '</comment>');
//
//                        $lc = new LinkClick();
//                        $lc->setIdOld($lc->getId());
//                        $lc->setRecipient($recipient);
//                        $lc->setLinkCampaignLang($linkCampaignLang);
//                        $lc->setCreated($this->getDateCorrect($lcOld->getDateConsultation()));
//
//                        $this->om->persist($lc);
//                        $this->om->flush();
//                    } else {
//                        $this->output->writeln('<error>LinkCampaignLang: ' . $lien->getId() . ' / CampagneId: ' . $lien->getCampagne()->getId() . '</error>');
//                    }
//                }
//            }
//
////            if ($a >= 100) {
////                $a = 0;
////
////                $this->output->writeln('<error>Recipient: FLUSH</error>');
////
////                $this->om->flush();
////                $this->om->clear(Recipient::class);
////            }
//        }
//
//        $this->emMail->clear();
//        $this->om->clear();

        //bounce----------------------------------------------------------------
//        $this->getBounces();

        return 1;
    }

    private function getBounces()
    {
        $elements = $this->iniElements(\Bo\MailerBundle\Entity\Bounce::class, Bounce::class, false, false, 100);

        foreach ($elements as $element) {
            if (!filter_var($element->getBounceAddress(), FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $exist = $this->om->getRepository(Bounce::class)->findOneBy(['email' => $element->getBounceAddress()]);

            if (!$exist) {
                $bounce = new Bounce();
                $bounce->setIdOld($element->getId());
                $bounce->setEmail(strtolower(trim($element->getBounceAddress())));
                $bounce->setSubject($element->getSubject());
                $bounce->setTextPlain($element->getTextPlain());
                $bounce->setTextHtml($element->getTextHtml());
                $bounce->setCode($element->getStatusCode());
                $bounce->setStatusInfo($element->getStatusInfo());
                $bounce->setIsStandBy($element->getIsEmailStandby());
//                $bounce->setCount($element->getCount());
                $bounce->setDateReceived($element->getDateReceived());
//                $bounce->setCreatedDist($this->getDateCorrect($element->getCreated()));
//                $bounce->setUpdatedDist($this->getDateCorrect($element->getUpdated()));
                $bounce->setCreated($this->getDateCorrect($element->getCreated()));
                $bounce->setUpdated($this->getDateCorrect($element->getUpdated()));

                $this->om->persist($bounce);
                $this->om->flush();
                $this->om->detach($bounce);
            }
        }

        $this->om->clear();
        $this->omOld->clear();

        if (count($elements) > 0) {
            $this->getBounces();
        }
    }
}
