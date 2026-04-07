<?php

namespace Nicotec\EmailingBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use Nicotec\EmailingBundle\State\CampaignStatMonthOverAYearProvider;

#[Get(
    shortName: 'ntemCampaignStatMonthOverAYear',
    provider: CampaignStatMonthOverAYearProvider::class
)]
class CampaignStatMonthOverAYear
{
    #[ApiProperty(identifier: true)]
    public string $id = '_';

    public string $unit;

    public array $dates = [];

    public array $data = [];
}
