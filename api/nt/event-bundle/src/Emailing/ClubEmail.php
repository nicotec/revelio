<?php

namespace Nicotec\EventBundle\Emailing;

use Bo\AdminBundle\Model\Event;
use Bo\AdminBundle\Model\EventDate;
use Bo\AdminBundle\Entity\HistoDoc;
use Bo\AdminBundle\Model\Actionnaire;
use Bo\MailerBundle\Entity\Campagne;
use Bo\MailerBundle\Entity\Destinataire;
use DateTime;
use Doctrine\Persistence\ManagerRegistry;
use Exception;
use Swift_Mailer;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Routing\RouterInterface;

/**
 * @deprecated
 * @todo bien vérifier avant migration
 *
 * Class ClubEmail
 * @package App\Utils\Club
 */
class ClubEmail
{
    private $kernel;
    private $request;
    private $om;
    private $omMail;
    private $mailer;
    private $router;
    private $clientName;
    private $mailjet;
    private $emailFromClub;
    private $domain;
    private $localeUserDefault;
    private $pathChangePassword;

    public function __construct(KernelInterface $kernel, RequestStack $requestStack, ManagerRegistry $doctrine, Swift_Mailer $mailer, RouterInterface $router, $mailjet = false)
    {
        $this->kernel = $kernel;
        $this->request = $requestStack->getCurrentRequest();
        $this->om = $doctrine->getManager();
        $this->omMail = $doctrine->getManager('mail');
        $this->mailer = $mailer;
        $this->router = $router;
        $this->clientName = $_SERVER['CLIENT_NAME'];
        $this->mailjet = $mailjet;
//        $this->emailFromClub = $emailFromClub;
//        $this->domain = $domain;
//        $this->urlPrefix = $urlPrefix;
//        $this->localeUserDefault = $localeUserDefault;

        $config = $this->om->getRepository('AppBundle:EvConfig')->getEvent();
        $this->emailFromClub = $config->getEmailFromClub();

        if ($this->kernel->isDebug()) {
            $this->domain = $config->getDomainDev();
        } else {
            $this->domain = $config->getDomain();
        }

        $this->localeUserDefault = $config->getLocaleUserDefault();
        $this->pathChangePassword = $config->getPathChangePassword();
    }

    public function sendClubInscriptionOnline($model, $replaces = [])
    {
        return $this->sendEmailByMnemonic($model, 'club_inscription_online', $replaces);
    }

    public function sendClubInscriptionValidation($model, $replaces = [])
    {
        return $this->sendEmailByMnemonic($model, 'club_inscription_validation', $replaces);
    }

    public function sendClubJustificatif($model, $replaces = [])
    {
        return $this->sendEmailByMnemonic($model, 'club_inscription_justificatif', $replaces);
    }

    public function sendClubPasswordRappel($model, $replaces = [])
    {
        return $this->sendEmailByMnemonic($model, 'club_password_rappel', $replaces);
    }

    public function sendClubInscriptionEvenement($model, EventDate $eventDate, $replaces = [])
    {
        $replaces = $this->getParamsEvent($model, $eventDate, $replaces);

        return $this->sendEmailByMnemonic($model, 'club_inscription_evenement', $replaces);
    }

    public function sendClubConfirmationEvenement($model, EventDate $eventDate, $replaces = [])
    {
        $replaces = $this->getParamsEvent($model, $eventDate, $replaces);

        return $this->sendEmailByMnemonic($model, 'club_confirmation_evenement', $replaces);
    }

    /**
     * Inscription au événement
     */
    private function getParamsEvent($model, EventDate $eventDate, $replaces = [])
    {
        $language = false;
        if (method_exists($model, 'getLanguage')) {
            $language = $model->getLanguage();
        }

        /* @var $event Event */
        $event = $eventDate->getEvent();
        $eventDate->setTranslatableLocale($language);

        /** @var @todo règle à supprimer voir le todo de Event.orm.xml->$titre */
        if ($eventDate->getIntituleTrad()) {
            $titre = $eventDate->getIntituleTrad();
        } else {
            $titre = $event->getTitre();

            if (!$titre) {
                $titre = $event->getTitreInterne();
            }
        }

        $evenementDate = false;
        if ($eventDate->getDate()) {
            $evenementDate = $eventDate->getDate()->format('d/m/Y');

            if ($eventDate->getDateFin()) {
                $evenementDate .= ' > ' . $eventDate->getDateFin()->format('d/m/Y');
            }
        }

        $ad = function ($element, $noBr = false) {
            if (trim($element)) {
                $r = $element;

                if (!$noBr) {
                    $r .= '<br>';
                }

                return $r;
            }

            return null;
        };

        $adresse = $ad($eventDate->getDenomination())
            . $ad($eventDate->getAddress())
            . $ad($eventDate->getZipcode() . ' ' . $eventDate->getCity())
            . $ad($eventDate->getCountry(), true);

        $replacesEventDate = [
            'evenementTitre'       => $titre,
            'evenementDescription' => $eventDate->getDescriptionTrad(),
            'evenementDate'        => $evenementDate,
            'evenementLieu'        => $adresse,
        ];

        return $replaces + $replacesEventDate;
    }

    /**
     * @param $model Actionnaire
     * @param $mnemonic
     * @param array $replaces
     * @return boolean
     * @throws Exception
     *
     */
    public function sendEmailByMnemonic($model, $mnemonic, $replaces = [])
    {
        if (!is_object($model)) {
            return false;
        }

        $className = ucfirst($this->om->getClassMetadata(get_class($model))->getTableName());

        if (!filter_var($model->getEmail(), FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $language = false;
        if (method_exists($model, 'getLanguage')) {
            $language = $model->getLanguage();
        }

        $email = $this->om->getRepository('BoAdminBundle:Email')->findOneBy([
            'mnemonic' => $mnemonic,
        ]);

        if (!$email) {
            if ($this->kernel->isDebug()) {
                throw new Exception('mnemonic invalide: ' . $mnemonic);
            } else {
                return false;
            }
        }

        $replacesModel = [
            'civilite' => false,
            'nom'      => ucfirst($model->getNom()),
            'prenom'   => ucfirst($model->getPrenom()),
            'email'    => method_exists($model, 'getEmail') ? $model->getEmail() : false,
            'username' => method_exists($model, 'getUsername') ? $model->getUsername() : false,
        ];

        if ($className == 'Actionnaire') {
            $replacesModel['clubIdentifiant'] = $model->getClubIdentifiant();
            $replacesModel['clubPassword'] = $model->getClubPassword();
            $replacesModel['username'] = $model->getUsername();
            $replacesModel['password'] = $model->getPassword();
        }

        if ($model->getCivilite()) {
            $replacesModel['civilite'] = $model->getCivilite()->getNom();
        }

        $parametersFinal = array_merge($replaces, $replacesModel);

        $sujetModel = $email->getSujet() ? $email->getSujet() : '-';
        $bodyModel = $email->getCorp() ? $email->getCorp() : '-';
        $bodyNoHtmlModel = $email->getCorpNoHtml() ? $email->getCorpNoHtml() : '-';

        $suffixe = ucfirst($language);
        if (!$language || $language == 'fr' || !method_exists($email, 'getSujet' . $suffixe)) {
            //
        } else {
            if ($email->{'getSujet' . $suffixe}()) {
                $sujetModel = $email->{'getSujet' . $suffixe}();
            }

            if ($email->{'getCorp' . $suffixe}()) {
                $bodyModel = $email->{'getCorp' . $suffixe}();
            }

            if ($email->{'getCorpNoHtml' . $suffixe}()) {
                $bodyNoHtmlModel = $email->{'getCorpNoHtml' . $suffixe}();
            }
        }

        $urlChangePassword = '';
        $slug = false;
//        $locale = $model->getLanguage() ? $model->getLanguage() : $this->localeUserDefault;
        $locale = $this->localeUserDefault;
        if (stristr($bodyModel, 'urlChangePassword') !== false
            || stristr($bodyNoHtmlModel, 'urlChangePassword') !== false) {
            $slug = $model->pwChange();

            try {
                $urlChangePassword = $this->router->generate($this->pathChangePassword, [
                    '_locale' => $locale,
                    'slug'    => $slug,
                ], UrlGeneratorInterface::ABSOLUTE_URL);
            } catch (RouteNotFoundException $e) {
                $urlChangePassword = $this->domain . $this->pathChangePassword;
            }
        }

        $twig = new \Twig\Environment(new \Twig\Loader\ArrayLoader([
            'urlChangePassword' => $urlChangePassword,
            'sujet'             => $sujetModel,
            'body'              => $bodyModel,
            'bodyNoHtml'        => $bodyNoHtmlModel,
        ]));

        $urlChangePassword = $twig->render('urlChangePassword', ['slug' => $slug, 'locale' => $locale]);

        $parametersFinal['urlChangePassword'] = $urlChangePassword;

        $sujet = $twig->render('sujet', $parametersFinal);
        $body = $twig->render('body', $parametersFinal);
        $bodyNoHtml = $twig->render('bodyNoHtml', $parametersFinal);

        $replace = $this->request->getScheme() . '://' . $this->request->getHttpHost() . '/';
        $body = str_replace(['../../../../', '../../../'], [$replace, $replace], $body);

//        $swiftMessage = new \Swift_Message();
//        $swiftMessage->setSubject($sujet)
//            ->setFrom($this->emailFromClub)
//            ->setTo([$model->getEmail() => $model->getNom() . ' ' . $model->getPrenom()])
//            ->setCc('supportfdm@fdmanagement.fr')
//            ->setReturnPath('emailing@fdmanagement.fr')
//            ->setBody($body, 'text/html')
//            ->addPart($bodyNoHtml, 'text/plain');
//
//        $this->security($swiftMessage);

//        $isSend = $this->mailer->send($swiftMessage);
        $isSend = true;

        $c = new Campagne();
        $c->setEmail($this->emailFromClub);
        $c->setSujet($sujet);
        $c->setBody($body);
        $c->setDateEnvoie(new \DateTime());
        $c->setNbrMail(1);

        $d = new Destinataire();
        $d->setCampagne($c);
        $d->setEmail($model->getEmail());

        $this->omMail->persist($c);
        $this->omMail->persist($d);
        $this->omMail->flush();

        if ($isSend) {
            $histoDoc = new HistoDoc();
            $histoDoc->setDaterdv(new DateTime);
            $histoDoc->setEmail($email);
            $histoDoc->{'set' . $className}($model);

            $this->om->persist($histoDoc);
            $this->om->flush();
        } else {
            die('le mail n\'est pas envoyé');
        }

        return $isSend;
    }
}
