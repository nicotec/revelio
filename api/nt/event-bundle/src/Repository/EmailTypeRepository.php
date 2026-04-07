<?php

namespace Nicotec\EventBundle\Repository;

use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\EmailType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Intl\Languages;

class EmailTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmailType::class);
    }

    public function getLanguagesAvailable(EmailType $emailType, string $languageInterface): array
    {
        $languagesAvailable = Languages::getNames($languageInterface);

        $config = $this->_em->getRepository(Config::class)->getConfigCurrent();

        foreach ($emailType->getEmails() as $email) {
            unset($languagesAvailable[$email->getLanguage()]);
        }

        $results = [];
        foreach ($languagesAvailable as $iso => $language) {
            if (false === array_search($iso, $config->getLanguagesAvailable())) {
                continue;
            }

            $results[] = [
                'iso' => $iso,
                'language' => ucwords($language),
            ];
        }

        return $results;
    }
}
