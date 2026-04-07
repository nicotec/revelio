<?php

namespace Nicotec\EmailingBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use Nicotec\EmailingBundle\State\CampaignStatHourProvider;

#[Get(
    shortName: 'ntemCampaignStatHour',
    provider: CampaignStatHourProvider::class
)]
class CampaignStatHour
{
    /** @var string campaignId */
    #[ApiProperty(identifier: true)]
    public string $id;

    public ?array $results = [];
}
