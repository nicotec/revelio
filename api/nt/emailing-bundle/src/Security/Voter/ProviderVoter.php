<?php

namespace Nicotec\EmailingBundle\Security\Voter;

use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\EmailingBundle\Entity\MailFrom;
use Nicotec\EmailingBundle\Entity\Provider;

class ProviderVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'PROVIDER_CREATE',
            'PROVIDER_READ',
            'PROVIDER_EDIT',
            'PROVIDER_DELETE',
        ];
    }

    public function getFamily(): string
    {
        return 'emailing';
    }

    public function getCategory(): string
    {
        return 'provider';
    }

    public function getNameVoterList(): string
    {
        return 'PROVIDER_READ';
    }

    public function getSupportsList(): array
    {
        return [
            MailFrom::class,
            Provider::class,
        ];
    }
}
