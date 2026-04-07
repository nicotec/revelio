<?php

namespace Nicotec\EmailingBundle\Security\Voter;

use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\EmailingBundle\Entity\Bounce;

class BounceVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'BOUNCE_CREATE',
            'BOUNCE_READ',
            'BOUNCE_EDIT',
            'BOUNCE_DELETE',
        ];
    }

    public function getFamily(): string
    {
        return 'emailing';
    }

    public function getCategory(): string
    {
        return 'bounce';
    }

    public function getNameVoterList(): string
    {
        return 'BOUNCE_READ';
    }

    public function getSupportsList(): array
    {
        return [
            Bounce::class,
        ];
    }
}
