<?php

namespace Nicotec\EventBundle\Repository;

use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\Email;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EventBundle\Entity\EmailType;

class EmailRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Email::class);
    }

    public function addLanguage(EmailType $emailType, string $language): Email
    {
        $email = $this->findOneBy(['emailType' => $emailType, 'language' => $language]);

        if (!$email) {
            $email = (new Email())
                ->setEmailType($emailType)
                ->setLanguage($language)
                ->setSubject("***" . $language . ' - ' . $emailType->getSlug() . "***")
                ->setWysiwygHtml("***" . $language . ' - ' . $emailType->getSlug() . "***")
                ->setIsValid(false)
            ;

            $this->_em->persist($email);
            $this->_em->flush();
        }

        return $email;
    }

    public function getEmailBy(string $slug, string $language = null): Email
    {
        $config = $this->_em->getRepository(Config::class)->findOneBy([]);
        $emailType = $this->_em->getRepository(EmailType::class)->findOneBy(['slug' => $slug]);

        $email = $this->findOneBy([
            'emailType' => $emailType,
            'language' => $language,
        ]);

        if (!$email) {
            $email = $this->findOneBy([
                'emailType' => $emailType,
                'language' => $config->getLanguageDefault(),
            ]);
        }

        if (!$email) {
            $email = $this->findOneBy([
                'emailType' => $emailType,
            ]);
        }

        return $email;
    }
}
