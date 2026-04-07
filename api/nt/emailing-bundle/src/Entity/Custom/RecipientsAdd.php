<?php

namespace Nicotec\EmailingBundle\Entity\Custom;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @deprecated ?????? => state
 */
#[ApiResource(
    shortName: 'ntemRecipientsAdd',
//    collectionOperations: [],
//    itemOperations: ['patch', 'delete'],
    operations: [
        new Get(),
        new GetCollection()
    ],
    paginationEnabled: false,
)]
final class RecipientsAdd
{
    /** id = Uuid -> CampaignId */
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public LazyUuidFromString|string $id;

    public array $recipientsId = [];
}
