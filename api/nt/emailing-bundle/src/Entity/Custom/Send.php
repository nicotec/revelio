<?php

namespace Nicotec\EmailingBundle\Entity\Custom;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @deprecated ?????? => state
 */
#[ApiResource(
    shortName: 'ntemSend',
    paginationEnabled: false,
)]
final class Send
{
    /** id = Uuid -> CampaignId */
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public LazyUuidFromString|string $id;

    public array $recipientsId = [];
}
