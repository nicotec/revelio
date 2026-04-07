<?php

namespace Nicotec\EventBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\Email;
use Nicotec\EventBundle\Entity\EmailType;
use Symfony\Component\Yaml\Yaml;

class Setup
{
    public function __construct(private EntityManagerInterface $om)
    {
    }

    public function ini(): void
    {
        $this->addEmailType();
        $this->addConfig();
    }

    public function addConfig(): void
    {
        $config = $this->om->getRepository(Config::class)->getConfigCurrent();

        if (!$config) {
            $config = new Config();

            $this->om->persist($config);
            $this->om->flush();
        }
    }

    public function addEmailType(): void
    {
        $emails = Yaml::parseFile(__DIR__ . '/../../config/ini/emails_default.yaml');

        foreach (EmailType::SLUGS as $slug) {
            $emailType = $this->om->getRepository(EmailType::class)->findOneBy(['slug' => $slug]);

            if (!$emailType) {
                $emailType = new EmailType();
                $emailType->setSlug($slug);

                $this->om->persist($emailType);
            }

            foreach ($emails as $language => $emailTrad) {
                $email = $this->om->getRepository(Email::class)->findOneBy([
                    'emailType' => $emailType,
                    'language'  => $language,
                ]);

                if (!$email) {
                    $email = new Email();
                    $email->setEmailType($emailType);
                    $email->setLanguage($language);

                    $this->om->persist($email);
                }

                if (!$email->getSubject()) {
                    $email->setSubject($emailTrad[$slug]['subject']);
                }

                if (!$email->getWysiwygHtml()) {
                    $email->setWysiwygHtml($this->template($language, $emailTrad[$slug]['html']));
                }
            }

            $this->om->flush();
        }
    }

    private function template(string $language, string $html): string
    {
        return <<<eof
<!DOCTYPE html>
<html lang="{$language}">
<head>
    <meta charset="UTF-8">
</head>
<body>
    {$html}
</body>
</html>
eof;
    }

}
