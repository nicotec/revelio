<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\UserGroup;
use Symfony\Component\Intl\Languages;

class ModelNewsletterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModelNewsletter::class);
    }

    public function getLanguagesAvailable(ModelNewsletter $modelNewsletter): array
    {
        $userGroup = $this->_em->getRepository(UserGroup::class)->getUserGroupCurrent();

        $languagesAvailable = $userGroup->getLanguagesAvailable();

        $isAvailableAll = [];
        foreach ($modelNewsletter->getModelNewsletterLangs() as $modelNewsletterLang) {
            $isAvailableAll[$modelNewsletterLang->getLanguage()] = true;
        }

        $results = [];
        foreach ($languagesAvailable as $languageAvailable) {
            $results[] = [
                'language' => $languageAvailable,
                'isAvailable' => !isset($isAvailableAll[$languageAvailable]),
            ];
        }

        return $results;
    }


    public function getLastEmailUse(): array
    {
        $modelNewsletter = $this->createQueryBuilder('a')
            ->where("a.email IS NOT NULL AND a.email != ''")
            ->setMaxResults(1)
            ->orderBy('a.created', 'desc')
            ->getQuery()
            ->getOneOrNullResult();

        $data['email'] = null;

        if ($modelNewsletter) {
            $data = [
                'email' => $modelNewsletter->getEmail(),
                'domain' => substr(strstr($modelNewsletter->getEmail(), '@'), 1),
                'name' => strstr($modelNewsletter->getEmail(), '@', true),
            ];

            $domain = $this->_em->getRepository(Domain::class)->findOneBy(['name' => $data['domain']]);
            $data['domainId'] = $domain?->getName();
        }

        return $data;
    }

    public function duplicate(ModelNewsletter $modelNewsletterOld): ModelNewsletter
    {
        $modelNewsletter = clone $modelNewsletterOld;
        $this->_em->persist($modelNewsletter);

        foreach ($modelNewsletterOld->getModelNewsletterLangs() as $modelNewsletterLangOld) {
            $modelNewsletterLang = clone $modelNewsletterLangOld;
            $modelNewsletterLang->setModelNewsletter($modelNewsletter);

            $this->_em->persist($modelNewsletterLang);

            foreach ($modelNewsletterLangOld->getModelNewsletterLangAttachments() as $modelNewsletterLangAttachmentOld) {
                $modelNewsletterLangAttachment = clone $modelNewsletterLangAttachmentOld;
                $modelNewsletterLangAttachment->setModelNewsletterLang($modelNewsletterLang);

                $this->_em->persist($modelNewsletterLangAttachment);
            }
        }

        $this->_em->flush();

        return $modelNewsletter;
    }
}
