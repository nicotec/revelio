<?php

namespace Nicotec\EmailingBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use Nicotec\EmailingBundle\State\CampaignStatLinkProvider;

#[Get(
    shortName: 'ntemCampaignStatLink',
    provider: CampaignStatLinkProvider::class
)]
class CampaignStatLink
{
    /** @var string campaignId */
    #[ApiProperty(identifier: true)]
    public string $id;

    public ?array $results = [];
}
