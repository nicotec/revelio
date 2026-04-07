<?php

namespace Nicotec\EventBundle\Util;

//use Nicotec\EventBundle\Entity\External\NtEventClubTrait;
//use Nicotec\EventBundle\Manager\EventManager;
//use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

/**
 * @deprecated
 */
class ClubChangePassword
{
//    private $om;
//    private $encoder;
//    private $password;
//    /**
//     * @var NtEventClubTrait
//     */
//    private $entity;
//    private $error;
//
//    public function __construct(EventManager $om, UserPasswordEncoderInterface $encoder)
//    {
//        $this->om = $om;
//        $this->encoder = $encoder;
//    }
//
//    public function isValid(string $className, string $code, string $password)
//    {
//        $this->entity = $this->om->getRepository($className)->findOneBy(['clubPwCode' => $code]);
//        $this->password = $password;
//        if (!in_array(NtEventClubTrait::class, class_uses($this->entity))) {
//            throw new \Exception('Trait ' . NtEventClubTrait::class . ' not found in ' . get_class($this->entity));
//        }
//
//        if (!$this->entity->isClubPwValid()) {
//            $this->error = 'club.security.codeDeprecated';
//
//            return false;
//        }
//
//        if (!preg_match('#^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$#', $password)) {
//            $this->error = 'club.security.passwordInvalid';
//
//            return false;
//        }
//
//        return true;
//    }
//
//    public function getError()
//    {
//        return $this->error;
//    }
//
//    public function encodePassword()
//    {
//        $encodePassword = $this->encoder->encodePassword($this->entity, $this->password);
//        $this->entity->setNtEventPassword($encodePassword);
//        $this->om->flush();
//    }
}
