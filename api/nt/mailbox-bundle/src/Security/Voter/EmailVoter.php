<?php

namespace Nicotec\MailboxBundle\Security\Voter;

use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\MailboxBundle\Entity\Email;

class EmailVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'MAILBOX_ACCESS',
        ];
    }

    public function getFamily(): string
    {
        return 'mailbox';
    }

    public function getCategory(): string
    {
        return 'ini';
    }

    public function getNameVoterList(): ?string
    {
        return 'MAILBOX_ACCESS';
    }

    public function getSupportsList(): array
    {
        return [
            Email::class
        ];
    }
}
