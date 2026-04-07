<?php

namespace Nicotec\EmailingBundle\Security\Voter;

use ApiPlatform\Doctrine\Orm\Paginator;
use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\EmailingBundle\Entity\Attachment;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignCategory;
use Nicotec\EmailingBundle\Entity\Image;

class CampaignVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'CAMPAIGN_CREATE',
            'CAMPAIGN_READ',
            'CAMPAIGN_EDIT',
            'CAMPAIGN_DELETE',
            'CAMPAIGN_EXPORT',
            'CAMPAIGN_RELAUNCH'
        ];
    }

    public function getFamily(): string
    {
        return 'emailing';
    }

    public function getCategory(): string
    {
        return 'campaign';
    }

    public function getNameVoterList(): string
    {
        return 'CAMPAIGN_READ';
    }

    public function getSupportsList(): array
    {
        return [
            Paginator::class,
            Attachment::class,
            Image::class,
            Campaign::class,
            CampaignCategory::class,
        ];
    }
}
