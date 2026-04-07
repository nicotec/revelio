<?php

namespace Nicotec\CrmBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\State\VoterUserList;
use Nicotec\CrmBundle\Entity\State\VoterUserSecurity;
use Nicotec\CrmBundle\Entity\VoterPermission;
use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\CrmBundle\Services\Security\VoterAccess;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

class VoterUserSecurityProvider implements ProviderInterface
{
    public function __construct(private VoterAccess $voterAccess)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): VoterUserSecurity
    {
        $voterUser = new VoterUserSecurity();
        $voterUser->voterName = $uriVariables['voterName'];
        $voterUser->isGranted = $this->voterAccess->isGranted($uriVariables['voterName']);

        return $voterUser;
    }
}
