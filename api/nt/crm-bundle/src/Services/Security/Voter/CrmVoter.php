<?php

namespace Nicotec\CrmBundle\Services\Security\Voter;

use Nicotec\CrmBundle\Entity\State\SearchGeneralState;
use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;

class CrmVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'VOTER_USER_SEARCH_GENERAL',
        ];
    }

    public function getFamily(): string
    {
        return 'crm';
    }

    public function getCategory(): string
    {
        return 'search';
    }

    public function getSupportsList(): array
    {
        return [
            SearchGeneralState::class,
        ];
    }
}
