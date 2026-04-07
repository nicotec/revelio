<?php

namespace Nicotec\EmailingBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\State\CampaignStatGeneralProvider;

#[Get(
    shortName: 'ntemCampaignStatGeneral',
    provider: CampaignStatGeneralProvider::class
)]
class CampaignStatGeneral
{
    #[ApiProperty(identifier: true)]
    public string $id = '_';

    public ?Campaign $lastCampaign = null;

    public ?int $nbEmailTotalSend = null;

    public ?int $nbSubscriptions = null;

    public ?int $nbCampaignsSend = null;

    public ?int $nbCampaignsNotSend = null;
}
