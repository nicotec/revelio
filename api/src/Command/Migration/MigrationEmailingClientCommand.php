<?php

namespace App\Command\Migration;

use Bo\AdminBundle\Entity\EmailCategorie;
use Bo\AdminBundle\Entity\Newsletter;
use Bo\AdminBundle\Entity\RelInstiTypedoc;
use Bo\AdminBundle\Entity\TypeDocInsti;
use Doctrine\ORM\EntityManager;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\LinkType;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Entity\ModelNewsletterLang;
use Nicotec\EmailingBundle\Entity\ModelNewsletterType;
use Nicotec\EmailingBundle\Entity\Subscription;
use Nicotec\EmailingBundle\Entity\SubscriptionLang;
use Nicotec\EmailingBundle\Manager\EmailingManager;
use Nicotec\ShareholderBundle\Entity\Investor;
use Nicotec\ShareholderBundle\Entity\Journalist;
use Nicotec\ShareholderBundle\Entity\Management;
use Nicotec\ShareholderBundle\Entity\Shareholder;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'mig:emc')]
abstract class MigrationEmailingClientCommand extends Command
{
    use MigrationTrait;

    /** @var EntityManager $omOld */
    private $omOld;
    /** @var EmailingManager|EntityManager $om */
    private $om;
    /** @var OutputInterface $output */
    private $output;

    public function __construct(private string $cn, ManagerRegistry $registry)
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
        $this->setDescription('migration emailing server');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->output = $output;

        $output->writeln('<info>' . $this->cn . '</info>');

        //ModelNewsletterType----------------------------------------------------------------
        $elements = $this->iniElements(EmailCategorie::class, ModelNewsletterType::class, false);

        foreach ($elements as $element) {
            /** @var ModelNewsletterType $model */
            $model = $this->om->getRepository(ModelNewsletterType::class)->findOneBy(['idOld' => $element->getId()]);

            if (!$model) {
                $model = new ModelNewsletterType();
                $model->setIdOld($element->getId());
                $model->setName($element->getNom());

                $this->om->persist($model);

                $this->output->writeln('<info>----------------ModelNewsletterType: ' . $element->getNom() . '----------------</info>');
            }
        }

        $this->om->flush();

        if (null === $this->om->getRepository(ModelNewsletterType::class)->findOneBy([])) {
            $model = new ModelNewsletterType();
            $model->setName('default');

            $this->om->persist($model);
            $this->om->flush();
        }

        $this->om->clear();


        //ModelNewsletter----------------------------------------------------------------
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

        /** @var Newsletter[] $elements */
        $elements = $this->iniElements(Newsletter::class, ModelNewsletter::class, false);

        foreach ($elements as $element) {
            $this->resetClassMetadata(ModelNewsletter::class);

            $exist = $this->om->getRepository(CampaignLang::class)
                ->findOneBy(['idOld' => $element->getId()]);

            if (!$exist) {
                $newsletterType = null;
                if ($element->getEmailCategorie()) {
                    /** @var ModelNewsletterType $newsletterType */
                    $newsletterType = $this->om->getRepository(ModelNewsletterType::class)
                        ->findOneBy(['idOld' => $element->getEmailCategorie()->getId()]);
                }

                $model = new ModelNewsletter();
                $model->setIdOld($element->getId());
                $model->setModelNewsletterType($newsletterType);
                $model->setEmail($element->getEmail());
                $model->setTitle($element->getSujet());
                $model->setIsArchive($element->getIsHide() ?? false);
//                $model->setInfos(['cadre' => $element->getCadre()]);
                $model->setCreated($this->getDateCorrect($element->getCreated()));
                $model->setUpdated($this->getDateCorrect($element->getUpdated()));

                $this->om->persist($model);

                if ($element->getContenu()) {
                    $body = $element->getContenu();
//                    $imgPreview = $this->connect->getImgPreview($element->getContenu());

                    foreach ($replaceOrigin as $key => $term) {
                        echo '////////' . $term . '*' . $replaceNew[$key] . "\n\r";
                        $body = str_replace($term, $replaceNew[$key], $body);
                    }

                    $fr = new ModelNewsletterLang();
                    $fr->setIsDefault(true);
                    $fr->setModelNewsletter($model);
                    $fr->setLanguage('fr');
                    $fr->setSubject($element->getSujet());
                    $fr->setWysiwygHtml($body);
//                    $fr->setTextHtmlOrigine($element->getContenuOrigine());
//                    $fr->setImgPreview($imgPreview['basename']);
                    $fr->setCreated($this->getDateCorrect($element->getCreated()));
                    $fr->setUpdated($this->getDateCorrect($element->getUpdated()));

                    $this->om->persist($fr);
                }

                if ($element->getContenuEn()) {
//                    $imgPreview = $this->connect->getImgPreview($element->getContenuEn());

                    foreach ($replaceOrigin as $key => $term) {
                        $bodyEn = str_replace($term, $replaceNew[$key], $element->getContenuEn());
                    }

                    $en = new ModelNewsletterLang();
                    $en->setIsDefault(true);
                    $en->setModelNewsletter($model);
                    $en->setLanguage('en');
                    $en->setSubject($element->getSujetEn());
                    $en->setWysiwygHtml($bodyEn);
//                    $en->setTextHtmlOrigine($element->getContenuOrigineEn());
//                    $en->setImgPreview($imgPreview['basename']);
                    $en->setCreated($this->getDateCorrect($element->getCreated()));
                    $en->setUpdated($this->getDateCorrect($element->getUpdated()));

                    $this->om->persist($en);
                }

                if ($element->getContenuNl()) {
//                    $imgPreview = $this->connect->getImgPreview($element->getContenuNl());

                    foreach ($replaceOrigin as $key => $term) {
                        $bodyNl = str_replace($term, $replaceNew[$key], $element->getContenuNl());
                    }

                    $nl = new ModelNewsletterLang();
                    $nl->setIsDefault(true);
                    $nl->setModelNewsletter($model);
                    $nl->setLanguage('nl');
                    $nl->setSubject($element->getSujetNl());
                    $nl->setWysiwygHtml($bodyNl);
//                    $nl->setTextHtmlOrigine($element->getContenuOrigineNl());
//                    $nl->setImgPreview($imgPreview['basename']);
                    $nl->setCreated($this->getDateCorrect($element->getCreated()));
                    $nl->setUpdated($this->getDateCorrect($element->getUpdated()));

                    $this->om->persist($nl);
                }

                $this->om->flush();
            }
        }

        $this->om->clear();


        //Subscription----------------------------------------------------------------
        /** @var TypeDocInsti[] $elements */
        $elements = $this->iniElements(TypeDocInsti::class, Subscription::class, false);

        foreach ($elements as $element) {
            $exist = $this->om->getRepository(Subscription::class)
                ->findOneBy(['idOld' => $element->getId()]);

            if (!$exist) {
                $model = new Subscription();
                $model->setIdOld($element->getId());

                $this->om->persist($model);

                if ($element->getNom()) {
                    $fr = new SubscriptionLang();
                    $fr->setSubscription($model);
                    $fr->setLanguage('fr');
                    $fr->setName($element->getNom());
                    $fr->setDescription($element->getDetailBorne());

                    $this->om->persist($fr);
                }

                if ($element->getNomEn()) {
                    $en = new SubscriptionLang();
                    $en->setSubscription($model);
                    $en->setLanguage('en');
                    $en->setName($element->getNomEn());
                    $en->setDescription($element->getDetailBorneEn());

                    $this->om->persist($en);
                }

                if ($element->getNomNl()) {
                    $nl = new SubscriptionLang();
                    $nl->setSubscription($model);
                    $nl->setLanguage('nl');
                    $nl->setName($element->getNomNl());

                    $this->om->persist($nl);
                }

                $this->om->flush();
            }
        }

        $this->om->clear();


//        //crm - HistoDoc----------------------------------------------------------------
//        $crmsClass = [
//            [Actionnaire::class => Shareholder::class],
//            [Investisseur::class => Investor::class],
//            [Journaliste::class => Journalist::class],
//            [\Bo\AdminBundle\Entity\Management::class => Management::class],
////            [\Bo\AdminBundle\Entity\Tpi::class => Tpi::class],
//        ];
//
//        $userGroup = null;
//
//        foreach ($crmsClass as $crmClass) {
//            $a = 0;
//
//            foreach ($crmClass as $classOld => $classNew) {
//                $ee = str_replace('Bo\AdminBundle\Entity\\', '', $classOld);
//
//                if (!$userGroup) {
//                    /** @var UserGroup $userGroup */
//                    $userGroup = $this->om->getRepository(UserGroup::class)->createGroupDefault();
//                }
//
//                $actionnaireOldsTab = $this->omOld->getRepository($classOld)->createQueryBuilder('a')
//                    ->select('a.id')
//                    ->andWhere('a.id > ' . $userGroup->{'get' . $ee . 'OldId'}())
//                    ->orderBy('a.id', 'asc')
//                    ->getQuery()->execute();
//
//                $this->output->writeln('<comment>COUNT: ' . $classOld . ' / count: ' . count($actionnaireOldsTab) . '</comment>');
//
//                foreach ($actionnaireOldsTab as $actionnaireOldTab) {
//                    $a++;
////                    $this->resetClassMetadata($classNew);
//
//                    /** @var Actionnaire|Investisseur $actionnaire */
//                    $actionnaire = $this->omOld->getRepository($classOld)->find($actionnaireOldTab['id']);
//
//                    if (!$actionnaire) {
//                        $this->output->writeln('<error>error: !$actionnaire NULL</error>');
//                        die();
//                    }
//
//                    $this->output->writeln('<info>OK: ' . $classNew . ' / ' . $actionnaire->getId() . '</info>');
//
//                    //campaignLang---------------------------------
//                    /** @var HistoDoc[] $histoDocs */
//                    if (strtolower($ee) === 'tpi') {
//                        continue;
//                    }
//
//                    $histoDocs = $this->omOld->getRepository(HistoDoc::class)->createQueryBuilder('a')
//                        ->andWhere('a.' . strtolower($ee) . ' = :ee')
//                        ->andWhere('a.newsletter IS NOT NULL')
//                        ->andWhere('a.daterdv IS NOT NULL')
//                        ->setParameter('ee', $actionnaire)
//                        ->getQuery()->execute();
//
//                    $this->output->writeln('<comment>MANY histoDocs: ' . $actionnaire->getId() . ' : ' . count($histoDocs) . '</comment>');
//
//                    foreach ($histoDocs as $histoDoc) {
//                        if ($histoDoc->{'get' . $ee}()) {
//                            /** @var CampaignLang $newsletter */
//                            $newsletter = $this->om->getRepository(CampaignLang::class)->createQueryBuilder('a')
//                                ->andWhere('a.subject = :subject')
////                                ->andWhere('a.created < :date')
//                                ->setParameters([
//                                    'subject' => $histoDoc->getNewsletter()->getSujet(),
////                                    'date'    => $histoDoc->getDaterdv(),
//                                ])
//                                ->orderBy('a.created', 'DESC')
//                                ->setMaxResults(1)
//                                ->getQuery()
//                                ->getOneOrNullResult();
//
//                            if ($newsletter) {
//                                /** @var Shareholder $shareholder */
//                                $shareholder = $this->om->getRepository($classNew)
//                                    ->findOneBy(['idOld' => $histoDoc->{'get' . $ee}()->getId()]);
//
//                                $this->output->writeln('<info>ADD: $histoDoc: ' . $histoDoc->getId() . '</info>');
//
//                                if ($newsletter->getCampaign() && $shareholder) {
//                                    $shareholder->addNtEmCampaign($newsletter->getCampaign());
//                                }
//                            } else {
//                                $this->output->writeln('<error>NO: $histoDoc: ' . $histoDoc->getId() . ' / '
//                                    . $histoDoc->getNewsletter()->getSujet() . '</error>');
//
////                                die();
//                            }
//                        }
//                    }
//
//                    //TypeDocInsti---------------------------------
//                    /** @var RelInstiTypedoc[] $ritds */
//                    $ritds = $this->omOld->getRepository(RelInstiTypedoc::class)->createQueryBuilder('a')
//                        ->andWhere('a.' . strtolower($ee) . ' = :ee')
//                        ->andWhere('a.typeDocInsti IS NOT NULL')
//                        ->setParameter('ee', $actionnaire)
//                        ->getQuery()->execute();
//
//                    foreach ($ritds as $ritd) {
//                        /** @var Shareholder $shareholder */
//                        $shareholder = $this->om->getRepository($classNew)
//                            ->findOneBy(['idOld' => $ritd->{'get' . $ee}()->getId()]);
//                        /** @var Subscription $subscription */
//
//                        $subscription = $this->om->getRepository(Subscription::class)
//                            ->findOneBy(['idOld' => $ritd->getTypeDocInsti()->getId()]);
//
//                        if ($shareholder && $subscription) {
//                            $this->output->writeln('<info>++++++++++++$ritd: ' . $ritd->getId() . '</info>');
//                            $shareholder->addNtEmSubscription($subscription);
//                        } else {
//                            if (!$shareholder) {
//                                $this->output->writeln('<error>++++++++++++$ritd:$classNew: '
//                                    . $classNew . '--' . $ritd->{'get' . $ee}()->getId() . '</error>');
//                            }
//
//                            if (!$subscription) {
//                                $this->output->writeln('<error>++++++++++++getTypeDocInsti: ' . $ritd->getTypeDocInsti()->getId() . '</error>');
//                            }
//                        }
//                    }
//
//                    if (!$userGroup) {
//                        /** @var UserGroup $userGroup */
//                        $userGroup = $this->om->getRepository(UserGroup::class)->findOneBy([]);
//                    }
//
//                    $userGroup->{'set' . $ee . 'OldId'}($actionnaireOldTab['id']);
//
//                    if ($a >= 100) {
//                        $a = 0;
//
//                        $this->om->flush();
//
//                        $this->om->clear();
//                        $this->omOld->clear();
//
//                        $userGroup = null;
//
//                        $this->output->writeln('<fg=white;bg=cyan>+++++++++++++++++++++FLUSH+++++++++++++++++++++</>');
//                    }
//                }
//
//                $this->om->flush();
//
//                $this->om->clear();
//                $this->omOld->clear();
//
//                $userGroup = null;
//            }
//
//            $this->output->writeln('<fg=white;bg=cyan>+++++++++++++++++++++FLUSH--OK+++++++++++++++++++++</>');
//        }


        //TypeDocInsti---------------------------------
        /** @var RelInstiTypedoc[] $ritds */
        $ritdsTab = $this->omOld->getRepository(RelInstiTypedoc::class)->createQueryBuilder('a')
            ->select('a.id')
            ->andWhere('a.typeDocInsti IS NOT NULL')
            ->orderBy('a.id', 'asc')
            ->getQuery()
            ->execute();

        $a = 0;
        foreach ($ritdsTab as $ritdTab) {
            $a++;

            /** @var RelInstiTypedoc $ritd */
            $ritd = $this->omOld->getRepository(RelInstiTypedoc::class)->find($ritdTab['id']);

            $ee = null;
            if ($ritd->getActionnaire()) {
                $ee = 'getActionnaire';
                $classNew = Shareholder::class;
            }

            if ($ritd->getJournaliste()) {
                $ee = 'getJournaliste';
                $classNew = Journalist::class;
            }

            if ($ritd->getManagement()) {
                $ee = 'getManagement';
                $classNew = Management::class;
            }

            if ($ritd->getInvestisseur()) {
                $ee = 'getInvestisseur';
                $classNew = Investor::class;
            }
//
//            if ($ritd->getAnalyste()) {
//                $ee = 'getAnalyste';
//                $classNew = Analyst::class;
//            }

            if (!$ee) {
                continue;
            }

            /** @var Shareholder $shareholder */
            $shareholder = $this->om->getRepository($classNew)
                ->findOneBy(['idOld' => $ritd->{$ee}()->getId()]);
            /** @var Subscription $subscription */

            $subscription = $this->om->getRepository(Subscription::class)
                ->findOneBy(['idOld' => $ritd->getTypeDocInsti()->getId()]);

            if ($shareholder && $subscription) {
                $this->output->writeln('<info>+++' . $ritd->getId() . ' (' . $classNew . ')</info>');
                $shareholder->addNtEmSubscription($subscription);
            } else {
                if (!$shareholder) {
                    $this->output->writeln('<error>++++++++++++$ritd:$classNew: '
                        . $classNew . '--' . $ritd->{'get' . $ee}()->getId() . '</error>');
                }

                if (!$subscription) {
                    $this->output->writeln('<error>++++++++++++getTypeDocInsti: ' . $ritd->getTypeDocInsti()->getId() . '</error>');
                }
            }

            if ($a >= 100) {
                $a = 0;
                $this->om->flush();
                $this->om->clear();

                $this->output->writeln('<success>-------------------------$ritd->getId(): ' . $ritd->getId() . '</success>');
            }
        }

        $this->om->flush();
        $this->om->clear();

        return 1;
    }
}
