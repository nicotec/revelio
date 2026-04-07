<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Entity\ModelNewsletterLang;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ModelNewsletterLangRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModelNewsletterLang::class);
    }

    public function addLanguage(ModelNewsletter $modelNewsletter, string $language): ModelNewsletterLang
    {
        $mnl = $this->findOneBy(['modelNewsletter' => $modelNewsletter, 'language' => $language]);

        if (!$mnl) {
//            $mnlDefault = $this->findOneBy(['modelNewsletter' => $modelNewsletter], ['created' => 'ASC']);

            $mnl = (new ModelNewsletterLang())
                ->setModelNewsletter($modelNewsletter)
                ->setLanguage($language)
                ->setSubject("***" . $language . "***")
                ->setWysiwygHtml("***" . $language . "***");

            $this->_em->persist($mnl);
            $this->_em->flush();
        }

        return $mnl;
    }
}
