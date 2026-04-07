<?php

namespace Nicotec\EventBundle\Repository;

use Nicotec\EventBundle\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private TokenStorageInterface $tokenStorage)
    {
        parent::__construct($registry, User::class);
    }

    public function getUserMailbox(): ?User
    {
        $userMailbox = null;

        /** @var UserInterface $userApp */
        $userApp = $this->tokenStorage->getToken();

        if ($userApp) {
            $userMailbox = $this->findOneBy(['email' => $userApp->getUserIdentifier()]);

            if (!$userMailbox) {
                $userMailbox = $this->createUser($userApp);
            }
        }

        return $userMailbox;
    }

    public function createUser(UserInterface $userApp): User
    {
        $user = $this->findOneBy([
            'entityId' => $userApp->getId(),
            'entityName' => get_class($userApp)
        ]);

        if (!$user) {
            $user = (new User())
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
