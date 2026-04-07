<?php

namespace Nicotec\EmailingBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use Nicotec\EmailingBundle\State\CampaignStatDonutProvider;

#[Get(
    shortName: 'ntemCampaignStatDonut',
    provider: CampaignStatDonutProvider::class
)]
class CampaignStatDonut
{
    /** @var string campaignId */
    #[ApiProperty(identifier: true)]
    public string $id;

    public ?array $results = [];
}
