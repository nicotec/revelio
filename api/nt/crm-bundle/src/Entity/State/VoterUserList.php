<?php

namespace Nicotec\CrmBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use Nicotec\CrmBundle\Entity\VoterPermission;
use Nicotec\CrmBundle\State\VoterUserListProvider;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'ntcrmVoterUserList',
    description: 'Liste de tous les voters + ini',
//    operations: [
//        new Get(),
//    ],
    paginationEnabled: false,
    provider: VoterUserListProvider::class,
)]
#[Get(
    normalizationContext: ['groups' => ['voterUser:read']],
//    security: "is_granted('VOTER_USER_READ', object)"
)]
class VoterUserList
{
    #[Groups(['voterUser:read'])]
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public string $id = '_';

    #[Groups(['voterUser:read'])]
    public UserInterface $user;

    /** @var VoterPermission[] */
    #[Groups(['voterUser:read'])]
    public array $voterPermissions = [];
}
