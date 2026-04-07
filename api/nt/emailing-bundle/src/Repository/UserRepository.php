<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\UserGroup;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private TokenStorageInterface $tokenStorage)
    {
        parent::__construct($registry, User::class);
    }

    public function getUserEmailing(): ?User
    {
        $userEmailing = null;

        /** @var UserInterface $userApp */
        $userApp = $this->tokenStorage->getToken();

        if ($userApp) {
            $userEmailing = $this->findOneBy(['email' => $userApp->getUserIdentifier()]);

            if (!$userEmailing) {
                $userEmailing = $this->createUser($userApp);
            }
        }

        return $userEmailing;
    }

    public function createUser(UserInterface $userApp): User
    {
        $user = $this->findOneBy([
            'entityId' => $userApp->getId(),
            'entityName' => get_class($userApp)
        ]);

        if (!$user) {
            $userGroup = $this->_em->getRepository(UserGroup::class)->createGroupDefault();

            $user = (new User())
                ->setUserGroup($userGroup)
                ->setEntityId($userApp->getId())
                ->setEntityName(get_class($userApp))
                ->setEmail($userApp->getUserIdentifier())
                ->setIsActive(true)
                ->setIsNotifyFinishedByEmail(true);

            $this->_em->persist($user);
            $this->_em->flush();
        }

        return $user;
    }
}
