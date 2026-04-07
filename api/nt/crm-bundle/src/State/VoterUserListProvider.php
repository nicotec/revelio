<?php

namespace Nicotec\CrmBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\State\VoterUserList;
use Nicotec\CrmBundle\Services\Security\VoterAccess;

class VoterUserListProvider implements ProviderInterface
{
    public function __construct(private VoterAccess            $voterAccess,
                                private EntityManagerInterface $em,
    )
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): VoterUserList
    {
        $user = $this->em->getRepository(User::class)->find($uriVariables['id']);
        $this->voterAccess->iniVotersByUser($user);
        $voterPermissions = $this->voterAccess->getVoterPermissionsByUser($user);

        $voterUser = new VoterUserList();
        $voterUser->user = $user;
        $voterUser->voterPermissions = $voterPermissions;

        return $voterUser;
    }
}
