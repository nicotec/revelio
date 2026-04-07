<?php

namespace Nicotec\EventBundle\Repository;

use DateInterval;
use DateTime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\UserClub;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

class UserClubRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry                     $registry,
                                private UserPasswordHasherInterface $userPasswordHasher,
                                private TokenStorageInterface       $tokenStorage
    )
    {
        parent::__construct($registry, UserClub::class);
    }

    public function getNbInscriptionNew(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as nb')
            ->andWhere('a.isActive = 0')
            ->andWhere('a.isUnsubscribe = 0')
            ->andWhere('a.isTrash = 0')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findUserClubByEmail(string $email): UserClub
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.email = :email')
            ->andWhere('a.isClub = 1')
            ->andWhere('a.isActive = 1')
            ->andWhere('a.isUnsubscribe = 0')
            ->setParameters([
                'email' => $email,
            ])
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @todo
     */
    public function register($data)
    {
        $config = $this->_em->getRepository(Config::class)->getConfigCurrent();

        $userClub = (new UserClub())
            ->setEmail($data['email']);

        if ($config->getIsJustificatoryRegistration()) {
            $userClub->setIsNotJustificatory(true);
        }

    }

    /**
     * @todo
     */
    public function createToken(string $email, string $password)
    {
        $user = $this->findUserClubByEmail($email);

        if (!$user) {
            $token = new UsernamePasswordToken($user, null, 'provider_actionnaire', ['ROLE_CLUB']);
            if ($token->isAuthenticated()) {
                $isPasswordValid = $this->userPasswordHasher->isPasswordValid($token->getUser(), $password);

                if ($isPasswordValid) {
                    if ($token->getUser()) {
                        $this->tokenStorage->setToken($token);

                        return true;
                    }
                }
            }
        }

        return false;
    }

    public function getRegisterByMonth(): array
    {
        $data = [];
        $categories = [];
        $max = 20;
        $dateStart = new DateTime();
        $dateStart->sub(new DateInterval('P1Y'))
            ->setDate($dateStart->format('Y'), $dateStart->format('m'), 1)
            ->setTime(0, 0);
        $dateIntStart = clone $dateStart;
        $dateIntEnd = clone $dateStart;
        $dateIntEnd->add(new DateInterval('P1M'));

        $expr = $this->_em->getExpressionBuilder();

        for ($x = 0; $x <= 12; $x++) {
            $count = $this->createQueryBuilder('a')
                ->select('COUNT(a.id)')
                ->where($expr->between('a.dateInscription', $dateIntStart->format('YmdHis'), $dateIntEnd->format('YmdHis')))
                ->getQuery()
                ->useQueryCache(true)
                ->enableResultCache(600)
                ->getSingleScalarResult();

            if ($count > $max) {
                $max = $count;
            }

            $data[] = $count;
            $categories[] = $dateIntStart->format('Y/m');

            $dateIntStart->add(new DateInterval('P1M'));
            $dateIntEnd->add(new DateInterval('P1M'));
        }

        return [
            'data' => $data,
            'categories' => $categories,
            'max' => round($max * 1.2),
        ];
    }
}
