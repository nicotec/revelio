<?php

namespace Nicotec\EventBundle\Util;

//use Nicotec\EventBundle\Emailing\EmailSend;
//use Nicotec\EventBundle\Entity\Config;
//use Nicotec\EventBundle\Entity\Email;
//use Nicotec\EventBundle\Entity\EmailType;
//use Nicotec\EventBundle\Manager\EventManager;
//use Symfony\Component\HttpFoundation\RequestStack;

/**
 * @deprecated
 */
class ConfigEvent
{
//    private $om;
//    private $config;
//    private $languageDefault;
//
//    public function __construct(EventManager $om, RequestStack $requestStack)
//    {
//        $this->om = $om;
//        $this->languageDefault = $requestStack->getCurrentRequest()->getLocale();
//
//        $this->config = $this->ini();
//    }
//
//    /**
//     * @todo
//     * @deprecated a deplacer et amméliorer dans NicotecEventBundleIni
//     * @return Config
//     */
//    public function ini(): Config
//    {
//        /** @var Config $config */
//        $config = $this->om->getRepository(Config::class)->findOneBy([
//            'code' => 'event'
//        ]);
//
//        if (!$config) {
//            $config = new Config();
//            $config->setAddressFrom('club@club.fr');
//            $config->setCode('event');
//            $config->setPathChangePassword('club.passNew');
//            $config->setLanguageDefault($this->languageDefault);
//            $config->setLanguagesAvailable([$this->languageDefault]);
//
//            $this->om->persist($config);
//
//            foreach (EmailSend::DEFAULT_SLUGS as $slug) {
//                if (!$this->om->getRepository(EmailType::class)->findOneBy(['slug' => $slug])) {
//                    $emailType = new EmailType();
//                    $emailType->setSlug($slug);
//                    if ($slug == EmailSend::user_password_reminder) {
//                        $emailType->setIsGeneratePassword(true);
//                    }
//
//                    $this->om->persist($emailType);
//
//                    $email = new Email();
//                    $email->setEmailType($emailType);
//                    $email->setLanguage($config->getLanguageDefault());
//                    $email->setWysiwygHtml('<html><body>
//Coucou {{ user.civility }} {{ user.firstname }} {{ user.lastname }}
//<br>urlChangePassword: {{ urlChangePassword }}
//</body></html>');
//
//                    $this->om->persist($email);
//                }
//            }
//        }
//
//        $this->om->flush();
//
//        return $config;
//    }
//
//    public function getConfig()
//    {
//        return $this->config;
//    }
}

