<?php

namespace Nicotec\CrmBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use Nicotec\CrmBundle\State\VoterUserSecurityProvider;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'ntcrmVoterUserSecurity',
    operations: [
        new Get(),
    ],
    paginationEnabled: false,
    provider: VoterUserSecurityProvider::class,
)]
class VoterUserSecurity
{
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public string $voterName;
    public bool $isGranted = false;
    public ?string $family;
    public ?string $category;
}
