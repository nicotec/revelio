<?php

namespace Nicotec\EmailingBundle\Repository\Campaign;

use DateInterval;
use DateTimeInterface;
use Nicotec\EmailingBundle\Entity\Attachment;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\MailFrom;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Entity\User;
use Nicotec\EmailingBundle\Services\Directory;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;
use Symfony\Component\Filesystem\Filesystem;

trait CampaignCreateTrait
{
    private Directory $directory;
    private DomHtmlAnalyse $htmlAnalyse;

    public function createModelToCampaign(ModelNewsletter $modelNewsletter, ?DateTimeInterface $dateSubmit = null, $isBat = false): Campaign
    {
        $this->removeBatByDate();

        $campaign = (new Campaign())
            ->setUser($this->_em->getRepository(User::class)->getUserEmailing())
            ->setMailFrom($this->_em->getRepository(MailFrom::class)->findOneBy([]))
            ->setDomain($this->_em->getRepository(Domain::class)->findOneByEmail($modelNewsletter->getEmail()))
            ->setModelNewsletter($modelNewsletter)
            ->setFromAddress($modelNewsletter->getEmail())
            ->setIsTest($isBat)
            ->setDateSubmit($dateSubmit);

        $this->_em->persist($campaign);

        $fs = new Filesystem();

        foreach ($modelNewsletter->getModelNewsletterLangs() as $modelNewsletterLang) {
            $campaignLang = (new CampaignLang())
                ->setCampaign($campaign)
                ->setSubject($modelNewsletterLang->getSubject())
                ->setTextHtmlOrigin($modelNewsletterLang->getHtmlEditorSelect())
//            ->setTextPlainOrigin($modelNewsletterLang->getTextPlain())
                ->setLanguage($modelNewsletterLang->getLanguage());

            $this->_em->persist($campaignLang);
            $this->_em->flush();

            $this->htmlAnalyse->ini($campaignLang);

            foreach ($modelNewsletterLang->getModelNewsletterLangAttachments() as $modelNewsletterLangAttachment) {
                $filenameOrigin = $this->directory->dirModelNewsletterLang($modelNewsletterLangAttachment) . '/' . $modelNewsletterLangAttachment->getFilenameCustom();

                if ($fs->exists($filenameOrigin)) {
                    $fs->mkdir($this->directory->dirCampaignLang($campaignLang));
                    $fs->copy($filenameOrigin,
                        $this->directory->dirCampaignLang($campaignLang) . '/' . $modelNewsletterLangAttachment->getFilenameCustom());

                    $attachment = (new Attachment())
                        ->setCampaignLang($campaignLang)
                        ->setFilename($modelNewsletterLangAttachment->getId() . '/' . $modelNewsletterLangAttachment->getName())
                        ->setFilenameCustom($modelNewsletterLangAttachment->getFilenameCustom())
                        ->setExtension($modelNewsletterLangAttachment->getExtension())
                        ->setSize($modelNewsletterLangAttachment->getSize());

                    $this->_em->persist($attachment);
                }
            }

            $this->_em->flush();
        }

        return $campaign;
    }

    public function removeBatByDate($duration = 'P30D'): void
    {
        $date = date_create();
        $date->sub(new DateInterval($duration));

        $this->createQueryBuilder('a')
            ->delete()
            ->where('a.created < :created')
            ->andWhere('a.isTest = :isTest')
            ->setParameters([
                'created' => $date,
                'isTest' => true,
            ])
            ->getQuery()
            ->execute();
    }
}
