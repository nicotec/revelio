<?php

namespace Nicotec\EmailingBundle\Security\Voter;

use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\EmailingBundle\Entity\Domain;

class DomainVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'DOMAIN_CREATE',
            'DOMAIN_READ',
            'DOMAIN_EDIT',
            'DOMAIN_DELETE',
        ];
    }

    public function getFamily(): string
    {
        return 'emailing';
    }

    public function getCategory(): string
    {
        return 'domain';
    }

    public function getNameVoterList(): string
    {
        return 'DOMAIN_READ';
    }

    public function getSupportsList(): array
    {
        return [
            Domain::class,
        ];
    }
}
