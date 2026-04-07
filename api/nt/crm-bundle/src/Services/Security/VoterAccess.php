<?php

namespace Nicotec\CrmBundle\Services\Security;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\VoterPermission;
use Nicotec\CrmBundle\Util\AutoconfigureTagCrmEnum;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;
use Symfony\Component\Security\Core\User\UserInterface;

class VoterAccess
{
    public function __construct(
        #[TaggedIterator(AutoconfigureTagCrmEnum::Voter->value)] private readonly iterable $handlers,
        private readonly EntityManagerInterface                                            $em,
        private readonly Security                                                          $security,
    )
    {
    }

    public function getUser(): UserInterface
    {
        return $this->security->getUser();
    }

    public function iniVotersByUser(UserInterface $user): void
    {
        /** @var AbstractVoterCrm $handler */
        foreach ($this->handlers as $handler) {
            foreach ($handler->getVotersName() as $voterName) {
                $this->addVoter(
                    $user,
                    $voterName,
                    true,
                    $handler->getFamily(),
                    $handler->getCategory(),
                );
            }
        }
    }

    /**
     * @return VoterPermission[]
     */
    public function getVoterPermissionsByUser(UserInterface $user): array
    {
        return $this->em->getRepository(VoterPermission::class)->findBy([
            'user' => $user,
        ], ['family' => 'asc', 'category' => 'asc', 'voterName' => 'asc']);
    }

    public function isGranted(string $voterName, null|bool $isIniGranted = null): bool
    {
        $voter = $this->findByVoterName($voterName);

        if ($voter) {
            return $voter->getIsGranted();
        } elseif ($isIniGranted !== null) {
            $this->addVoter($this->getUser(), $voterName, $isIniGranted);

            return $isIniGranted;
        }

//        throw new \Doctrine\DBAL\Driver\PDO\Exception($voterName . ' : voter not found');

        return false;
    }

    public function findByVoterName(string $voterName): VoterPermission|null
    {
        return $this->em->getRepository(VoterPermission::class)->findOneBy([
            'user' => $this->getUser(),
            'voterName' => $voterName,
        ]);
    }

    public function addVoter(UserInterface $user,
                             string        $voterName,
                             bool          $isGranted = false,
                             ?string       $family = null,
                             ?string       $category = null,
    ): void
    {
        $voterPermission = $this->em->getRepository(VoterPermission::class)->findOneBy([
            'user' => $user,
            'voterName' => $voterName,
        ]);

        if (!$voterPermission) {
            $voterPermission = (new VoterPermission())
                ->setUser($user)
                ->setVoterName($voterName);

            $this->em->persist($voterPermission);

            if ($family) {
                $voterPermission->setFamily($family);
            }

            if ($category) {
                $voterPermission->setCategory($category);
            }

            $voterPermission->setIsGranted($isGranted);
            $this->em->flush();
        }
    }
}
