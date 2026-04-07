<?php

namespace Nicotec\EventBundle\Util;

//use AppBundle\Entity\LogUserClub;
//use Bo\AdminBundle\Model\Actionnaire;
//use Doctrine\Common\Persistence\ObjectManager;
//use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

/**
 * @deprecated
 */
class LogUserClubService
{
//    const CODES = [
//        101 => ['Identification sur le club'],
//        102 => ['Déconnexion du club'],
//        103 => ['Visualisation à l\'événement : %s'],
//        104 => ['Inscription à l\'événement : %s'],
//        105 => ['Confirmation à l\'événement : %s'],
//        106 => ['Désister à l\'événement : %s'],
//        107 => ['Validation à l\'événement : %s'],
//        151 => ['Modification de son profil'],
//        152 => ['Annulation d\'inscription à l\'événement : %s'],
//        201 => ['Validation événement %s par %s', 'admin'],
////        '201' => 'Change de langue : %s',
//    ];
//
//    const COLORS = [
//        'admin' => '#cc0000',
//    ];
//
//    private $om;
//    private $tokenStorage;
//    private $logDedupe = [];
//
//    public function __construct(ObjectManager $om, TokenStorageInterface $tokenStorage)
//    {
//        $this->om = $om;
//        $this->tokenStorage = $tokenStorage;
//    }
//
//    private function getUser()
//    {
//        if (null === $token = $this->tokenStorage->getToken()) {
//            return null;
//        }
//
//        if (!is_object($user = $token->getUser())) {
//            return null;
//        }
//
//        if (!($user instanceof Actionnaire)) {
//            return null;
//        }
//
//        return $user;
//    }
//
//    public function add($code, array $informations = [])
//    {
//        if (!isset($this->logDedupe[$code]) && $this->getUser()) {
//            $luc = new LogUserClub();
//            $luc->setUser($this->getUser());
//            $luc->setCode($code);
//            $luc->setSerialize($informations);
//
//            $this->om->persist($luc);
//            $this->om->flush();
//
//            $this->logDedupe[$code] = 1;
//        }
//    }
//
//    public function remove($id)
//    {
//        $luc = $this->om->getRepository('AppBundle:LogUserClub')->find($id);
//
//        if ($luc) {
//            $this->om->remove($luc);
//            $this->om->flush();
//        }
//    }
//
//    public function removeAll()
//    {
//        $lucs = $this->om->getRepository('AppBundle:LogUserClub')->findAll();
//
//        foreach ($lucs as $luc) {
//            $this->om->remove($luc);
//            $this->om->flush();
//        }
//    }
//
//    public function findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
//    {
//        return $this->om->getRepository('AppBundle:LogUserClub')->findBy($criteria, $orderBy, $limit, $offset);
//    }
}
