<?php

namespace Nicotec\EmailingBundle\Security\Voter;

use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\EmailingBundle\Entity\Statistic;

class StatisticVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'STATISTIC_READ',
            'STATISTIC_EXPORT',
        ];
    }

    public function getFamily(): string
    {
        return 'emailing';
    }

    public function getCategory(): string
    {
        return 'statistic';
    }

    public function getSupportsList(): string
    {
        return Statistic::class;
    }
}
