<?php

namespace Nicotec\EventBundle\Util;

//use AppBundle\Club\Service\LogUserClubService;
//use AppBundle\Club\Util\ClubEmail;
//use AppBundle\Club\Util\Region\RegionFr;
//use AppBundle\Club\Util\Region\RegionBe;
//use Bo\AdminBundle\Entity\Civilite;
//use Bo\AdminBundle\Model\RelEventDateInsti;
//use Bo\AdminBundle\Model\Actionnaire;
//use Bo\AdminBundle\Model\CatEvent;
//use Bo\AdminBundle\Model\EventDate;
//use Doctrine\Bundle\DoctrineBundle\Registry;
//use Doctrine\Common\Collections\ArrayCollection;
//use Doctrine\Common\Persistence\ObjectManager;
//use Doctrine\ORM\EntityManager;
//use JMS\Serializer\Serializer;
//use Symfony\Component\Form\FormFactory;
//use Symfony\Component\HttpFoundation\Request;
//use Symfony\Component\HttpFoundation\RequestStack;
//use Symfony\Component\HttpKernel\Kernel;
//use Symfony\Component\Intl\Languages;
//use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
//use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
//use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

/**
 * @deprecated
 * @todo getNbParticipationByEvent changer pour les stats absolument
 */
class Clubbing
{
//    /**
//     * @var EntityManager
//     */
//    private $om;
//    private $kernel;
//
//    /**
//     * @var Request
//     */
//    private $request;
//    private $tokenStorage;
//    private $userPasswordEncoder;
//    private $formFactory;
//    private $serializer;
//    private $clubEmail;
//    private $logUserClubService;
//    private $bundleName;
//
//    public function __construct(Registry $doctrine,
//                                Kernel $kernel,
//                                RequestStack $requestStack,
//                                TokenStorageInterface $tokenStorage,
//                                UserPasswordEncoderInterface $userPasswordEncoder,
//                                FormFactory $formFactory,
//                                Serializer $serializer,
//                                ClubEmail $clubEmail,
//                                LogUserClubService $logUserClubService,
//                                $bundleName)
//    {
//        $this->om = $doctrine->getManager();
//        $this->kernel = $kernel;
//        $this->request = $requestStack->getCurrentRequest();
//        $this->tokenStorage = $tokenStorage;
//        $this->userPasswordEncoder = $userPasswordEncoder;
//        $this->formFactory = $formFactory;
//        $this->serializer = $serializer;
//        $this->clubEmail = $clubEmail;
//        $this->logUserClubService = $logUserClubService;
//        $this->bundleName = $bundleName;
//    }
//
//    public function getObjectManager()
//    {
//        return $this->om;
//    }
//
//    public function getKernel()
//    {
//        return $this->kernel;
//    }
//
//    public function getRequest()
//    {
//        return $this->request;
//    }
//
//    /**
//     * @param bool $isCamelcase
//     * @return string
//     * @deprecated
//     *
//     */
//    public function getBundleName($isCamelcase = false)
//    {
//        return $isCamelcase ? ucfirst($this->bundleName) : $this->bundleName;
//    }
//
//    public function getNoImage()
//    {
//        return 'assets/club/' . $this->bundleName . '/img/no-image.png';
//    }
//
//    public function getRootWebImage($image = false, $new = false)
//    {
//        if ($image || $new === true) {
//            return 'uploads/' . $this->bundleName . '/public/event/image/' . $image;
//        }
//
//        return $this->getNoImage();
//    }
//
//    public function getRootImage($image = false, $new = false)
//    {
//        return $this->kernel->getProjectDir() . '/public/' . $this->getRootWebImage($image, $new);
//    }
//
//    public function getRootUserDocument()
//    {
//        return $this->kernel->getProjectDir() . '/public' . $this->getDirUser();
//    }
//
//    public function getUserDocuments()
//    {
//        $scan = @scandir($this->getRootUserDocument());
//
//        return $scan ? $scan : [];
//    }
//
//    public function getDirUser()
//    {
//        return '/uploads/' . $this->bundleName . '/actionnaires/' . $this->getUser()->getId();
//    }
//
//    public function getUrlImage($image = false)
//    {
//        return $this->request->getScheme() . '://' . $this->request->getHttpHost() . '/' . $this->getRootWebImage($image);
//    }
//
//    public function getLocaleUser()
//    {
//        if ($this->getUser()) {
//            if ($this->getUser()->getLanguage()) {
//                return $this->getUser()->getLanguage();
//            }
//        }
//
//        return $this->getLocale();
//    }
//
//    public function getLocale()
//    {
//        if ($this->request->query->has('_locale')) {
//            return $this->request->query->get('_locale');
//        } else {
//            return $this->request->getLocale();
//        }
//    }
//
//    /**
//     * @param null $model
//     * @return mixed|null|Actionnaire
//     */
//    public function getUser($model = null)
//    {
//        if (is_object($model)) {
//            return $model;
//        }
//
//        $token = $this->tokenStorage->getToken();
//
//        if (!$token) {
//            return null;
//        }
//
//        if ($token->getUser() instanceof Actionnaire) {
//            return $token->getUser();
//        }
//
//        return null;
//    }
//
//    /**
//     * http://symfony.com/doc/current/security/custom_password_authenticator.html
//     * @param $username
//     * @param $plainPassword
//     * @return bool
//     */
//    public function createToken($username, $plainPassword)
//    {
//        $user = $this->om->getRepository('BoAdminBundle:Actionnaire')->loadClubUserByUsername($username);
//
//        if ($user) {
//            $token = new UsernamePasswordToken($user, null, 'provider_actionnaire', ['ROLE_CLUB']);
//            if ($token->isAuthenticated()) {
//                $isPasswordValid = $this->userPasswordEncoder->isPasswordValid($token->getUser(), $plainPassword);
//
//                if ($isPasswordValid) {
//                    if ($token->getUser()) {
//                        $this->tokenStorage->setToken($token);
//
//                        $this->logUserClubService->add('101');
//
//                        return true;
//                    }
//                }
//            }
//        }
//
//        return false;
//    }
//
//    public function setUserLanguage($language, Actionnaire $user = null)
//    {
//        $language = strtolower($language);
//        $user = $this->getUser($user);
//
//        if ($user) {
//            if (null !== Languages::getName($language)) {
//                $user->setLanguage($language);
//
//                return true;
//            }
//        }
//
//        return false;
//    }
//
//    public function isUserExistByEmail($email)
//    {
//        $actionnaire = $this->om->getRepository('BoAdminBundle:Actionnaire')->findOneBy([
//            'email' => trim(strtolower($email)),
//        ]);
//
//        if ($actionnaire) {
//            return true;
//        }
//
//        return false;
//    }
//
//    public function isUserClubByEmail($email)
//    {
//        $actionnaire = $this->om->getRepository('BoAdminBundle:Actionnaire')->findOneBy([
//            'email' => trim(strtolower($email)),
//        ]);
//
//        if ($actionnaire) {
//            if ($actionnaire->getIsClub()) {
//                return true;
//            }
//        }
//
//        return false;
//    }
//
//    public function getUserByRestriction(array $parameters)
//    {
//        $parameters = array_merge($parameters, [
//            'isClub' => true,
////            'isActive' => true, @todo remettre quand on aura activé la fonctionnalité
//        ]);
//
//        $actionnaire = $this->om->getRepository('BoAdminBundle:Actionnaire')->findOneBy($parameters);
//
//        return $actionnaire;
//    }
//
//    public function getCivilities()
//    {
//        $civilites = $this->om->getRepository('BoAdminBundle:Civilite')->createQueryBuilder('a')
//            ->where('a.isClub = :isClub')
//            ->setParameter('isClub', true)
//            ->getQuery()
//            ->getArrayResult();
//
//        $cs = [];
//        foreach ($civilites as $civilite) {
//            if (isset($civilite['genre' . ucfirst($this->request->getLocale())])) {
//                $civilite['nom'] = $civilite['genre' . ucfirst($this->request->getLocale())];
//            }
//
//            $cs[] = $civilite;
//        }
//
//        return $cs;
//    }
//
//    public function getSubscriptions()
//    {
//        $abooos = $this->om->getRepository('BoAdminBundle:TypeDocInsti')->createQueryBuilder('a')
//            ->where('a.isClub = :isClub')
//            ->setParameter('isClub', true)
//            ->getQuery()
//            ->getArrayResult();
//
//        $abos = [];
//        foreach ($abooos as $abooo) {
//            if (isset($abooo['nom' . ucfirst($this->request->getLocale())])) {
//                $abooo['nom'] = $abooo['nom' . ucfirst($this->request->getLocale())];
//            }
//
//            $abos[] = $abooo;
//        }
//
//        return $abos;
//    }
//
//    public function getStatutActionnaire()
//    {
//        //@todo faire StatutActionnaire / isClub = 1 . comme getCivilities() au dessus
//        return $this->om->getRepository('BoAdminBundle:StatutActionnaire')->findBy(['id' => [1, 2]]);
//    }
//
//    public function getCatEventUses()
//    {
//        $eventDates = $this->getEventDateResults(1, 100);
//
//        $catEvents = new ArrayCollection();
//        /** @var EventDate $eventDate */
//        foreach ($eventDates['eventDates'] as $eventDate) {
//            $catEvent = $eventDate->getCatEvent();
//            if ($catEvent) {
//                if (!$catEvents->contains($catEvent)) {
//                    $catEvents->add($catEvent);
//                }
//            }
//        }
//
//        return $catEvents;
//    }
//
//    public function getCatEvents()
//    {
//        $catEvents = $this->om->getRepository('BoAdminBundle:CatEvent')->findAll();
//
//        /** @var CatEvent $catEvent */
//        foreach ($catEvents as $catEvent) {
//            $catEvent->setTranslatableLocale($this->getLocale());
//        }
//
//        return $catEvents;
//    }
//
//    public function getRegionCode1Uses($country)
//    {
//        $eventDates = $this->getEventDateResults(1, 100);
//
//        $regionCode1s = [];
//        /** @var EventDate $eventDate */
//        foreach ($eventDates['eventDates'] as $eventDate) {
//            $countryEventDate = $eventDate->getCountry();
//
//            if ($countryEventDate == $country) {
//                $regionCode1 = $eventDate->getRegionCode1();
//                if ($regionCode1 && !isset($regionCode1s[$regionCode1])) {
//                    $regionName = false;
//
//                    /** @todo faire interface dans les classe region + class new RegionAll('FR') */
//                    if ($countryEventDate == 'FR') {
//                        $regionName = RegionFr::getRegions13ById($regionCode1);
//                    } elseif ($countryEventDate == 'BE') {
//                        $regionName = RegionBe::getRegionsById($regionCode1);
//                    }
//
//                    if ($regionName) {
//                        $regionCode1s[$regionCode1] = $regionName;
//                    }
//                }
//            }
//        }
//
//        return $regionCode1s;
//    }
//
//    /**
//     * @param $id
//     * @param bool $log
//     * @return EventDate
//     */
//    public function getEventDateById($id, $log = true)
//    {
//        /** @var EventDate $eventDate */
//        $eventDate = $this->om->getRepository('BoAdminBundle:EventDate')->find($id);
//        $eventDate->setTranslatableLocale($this->getLocale());
//
//        if ($log) {
//            $this->logUserClubService->add('103', [$eventDate->getIntitule()]);
//        }
//
//        return $eventDate;
//    }
//
//    /**
//     * Liste des inscriptions des événements
//     * myEventsAction
//     */
//    public function getUserEvents($model = null)
//    {
//        $redis = $this->om
//            ->getRepository('BoAdminBundle:RelEventDateInsti')
//            ->getUserEvents($this->getUser($model));
//
//        /** @var RelEventDateInsti $redi */
//        foreach ($redis as $redi) {
//            if ($eventDate = $redi->getEventDate()) {
//                $eventDate->setTranslatableLocale($this->getLocale());
//            }
//        }
//
//        return $redis;
//    }
//
//    /**
//     * @param $id
//     * @param null $model
//     * @return null|RelEventDateInsti
//     */
//    public function getUserInscriptionById($id, $model = null)
//    {
//        $redi = $this->om
//            ->getRepository('BoAdminBundle:RelEventDateInsti')
//            ->getUserInscriptionById($id, $this->getUser($model));
//
//        return $redi;
//    }
//
//    /**
//     * @param $eventDateId
//     * @param null $model
//     * @return null|RelEventDateInsti
//     */
//    public function getUserInscriptionByEventDateId($eventDateId, $model = null)
//    {
//        if (!$user = $this->getUser($model)) {
//            return null;
//        }
//
//        $redi = $this->om
//            ->getRepository('BoAdminBundle:RelEventDateInsti')
//            ->getUserInscriptionByEventDate($this->getEventDateById($eventDateId, false), $user);
//
//        return $redi;
//    }
//
//    /**
//     * Si l'utilisateur est déjà enregistré sur un événement à plusieurs date mais à inscription unique
//     * @param $eventDateId
//     * @return bool
//     */
//    public function isAlreadyRegisterOnEvent($eventDateId, $model = null)
//    {
//        if (!$user = $this->getUser($model)) {
//            return false;
//        }
//
//        $bool = $this->om->getRepository('BoAdminBundle:RelEventDateInsti')->isAlreadyRegisterOnEvent($this->getEventDateById($eventDateId, false), $user);
//
//        return $bool;
//    }
//
//    /**
//     * @param $id
//     * @param null $model
//     * @return bool
//     * @throws \Exception
//     */
//    public function setStatutValide($id, $model = null)
//    {
//        $redi = $this->getUserInscriptionById($id, $this->getUser($model));
//
//        if (!$redi) {
//            return false;
//        }
//
//        $redi->setStatut(RelEventDateInsti::STATUTS['VALIDER']);
//
//        $this->logUserClubService->add('107', [$redi->getEventDate()->getIntitule()]);
//
//        $this->om->flush();
//    }
//
//    /**
//     * @param $id
//     * @param $key
//     * @param null $model
//     * @return bool
//     * @throws \Exception
//     */
//    private function setStatutConf($id, $key, $logCode, $model = null)
//    {
//        if (false === array_search($key, RelEventDateInsti::STATUTS_CONF)) {
//            throw new \Exception('value STATUTS_CONF error');
//        }
//
//        $redi = $this->getUserInscriptionById($id, $this->getUser($model));
//
//        if (!$redi) {
//            return false;
//        }
//
//        $redi->setStatutConf($key);
//
//        $this->logUserClubService->add($logCode, [$redi->getEventDate()->getIntitule()]);
//
//        $this->om->flush();
//    }
//
//    public function setStatutConfConfirme($id, $model = null)
//    {
//        $key = RelEventDateInsti::STATUTS_CONF['CONFIRMER'];
//
//        $this->setStatutConf($id, $key, '105', $model);
//    }
//
//    public function setStatutConfDesiste($id, $model = null)
//    {
//        $key = RelEventDateInsti::STATUTS_CONF['DESISTER'];
//
//        $this->setStatutConf($id, $key, '106', $model);
//    }
//
//    /**
//     * @param $id
//     * @param null $model
//     * @return bool
//     */
//    public function isStatutRefuse($id, $model = null)
//    {
//        $redi = $this->getUserInscriptionById($id, $this->getUser($model));
//
//        if ($redi) {
//            if ($redi->getStatut() === RelEventDateInsti::STATUTS['REFUSER']) {
//                return true;
//            }
//        }
//
//        return false;
//    }
//
//    /**
//     * @param $id
//     * @param null $model
//     * @return bool
//     */
//    public function isStatutValider($id, $model = null)
//    {
//        $redi = $this->getUserInscriptionById($id, $this->getUser($model));
//
//        if (!$redi) {
//            return false;
//        }
//
//        if ($redi->getStatut() === RelEventDateInsti::STATUTS['VALIDER']) {
//            return true;
//        }
//
//        return false;
//    }
//
////    @todo !!! à faire ou pas
////    public function addUserInscriptionPublic(*******){}; Avec restriction
////    public function addUserInscriptionAdmin(*******){}; Sans restriction
//
//    /**
//     * @param $eventDateId
//     * @param $model
//     * @param null $accompagnants
//     * @param null $representant
//     * @param bool $isEmailInscription
//     * @return RelEventDateInsti|null
//     * @throws \Exception
//     */
//    public function saveUserInscription($eventDateId, $model, $accompagnants = null, $representant = null, $isEmailInscription = true)
//    {
//        $eventDate = $this->getEventDateById($eventDateId, false);
//
//        if (!$eventDate) {
//            return null;
//        }
//
//        //pas d'inscription hors période d'inscription
//        if (!$eventDate->isPeriodInscription()) {
//            return null;
//        }
//
//        $redi = $this->getUserInscriptionByEventDateId($eventDateId);
//        $isRediExist = $redi ? true : false;
//
//        //<-- $accompagnants
//        //@todo $accompagnants pas bien géré
//        //si l'inscription existe déjà
//        if ($isRediExist) {
//            $accompagnants = $redi->getAccompagnant();
//        }
//
//        //on formate les accompagnants que si renseignés
//        //@todo $accompagnants pas bien géré
//        if (!is_array($accompagnants) && $accompagnants !== null) {
//            if (trim($accompagnants)) {
//                $accompagnants = array_map('trim', explode(';', $accompagnants));
//            } else {
//                $accompagnants = [];
//            }
//        }
//        //--> $accompagnants
//
//        $redi = $this->om->getRepository('BoAdminBundle:RelEventDateInsti')->addUserInscription($eventDate, $model, $accompagnants, $representant, true);
//
//        if (!$isRediExist) {
//            $this->logUserClubService->add('104', [$eventDate->getIntitule()]);
//        }
//
//        if ($eventDate->getIsAutomaticValidatedRegistration()) {
////            $this->setStatutValide($redi->getId(), $model);
//            $this->setStatutConfConfirme($redi->getId(), $model);
//        }
//
//        //si création et envoie email autorisé
//        /** @var RelEventDateInsti $redi */
//        if (!$isRediExist && $isEmailInscription) {
//            //validation auto
////            if ($redi->isValider()) {
////                $this->clubEmail->sendClubInscriptionValidation($model);
////            } else {
//            $this->clubEmail->sendClubInscriptionEvenement($model, $this->getEventDateById($eventDateId, false), [
//                'date' => $eventDate->getDate()->format("H:i d/m/Y"),
//                'nbPersonne' => $redi->getNbPersonne(),
//                'accompagnants' => $accompagnants,
//            ]);
////            }
//        }
//
//        return $redi;
//    }
//
//    public function getEventDateResults($page = 1, $limit = 25, $pDate = false, $aDate = false, $rc1 = false, $rc2 = false, $cat = false, $country = false, $txt = false)
//    {
//        $eventDates = $this->om->getRepository('BoAdminBundle:EventDate')->getEventDateResults(
//            $page,
//            $limit,
//            $pDate,
//            $aDate,
//            $rc1,
//            $rc2,
//            $cat,
//            $country,
//            $txt,
//            true
//        );
//
//        /** @var EventDate $eventDate */
//        foreach ($eventDates['eventDates'] as $eventDate) {
//            $eventDate->setTranslatableLocale($this->getLocale());
//
//            if ($catEvent = $eventDate->getCatEvent()) {
//                $catEvent->setTranslatableLocale($this->getLocale());
//            }
//        }
//
//        return $eventDates;
//    }
}
