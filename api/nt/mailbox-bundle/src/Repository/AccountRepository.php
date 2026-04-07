<?php

namespace Nicotec\MailboxBundle\Repository;

use Nicotec\MailboxBundle\Entity\Account;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\MailboxBundle\Services\ProtocolConnect\ImapProtocol;
use Nicotec\MailboxBundle\Services\ProtocolConnect\MicrosoftGraphApiProtocol;
use Nicotec\MailboxBundle\Services\ProtocolConnect\ProtocolConnectInterface;

class AccountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry                   $registry,
                                private ImapProtocol              $imapProtocol,
                                private MicrosoftGraphApiProtocol $microsoftGraphApiProtocol)
    {
        parent::__construct($registry, Account::class);
    }

    public function getDivides(): array
    {
        return [
            ImapProtocol::name(),
            MicrosoftGraphApiProtocol::name()
        ];
    }

    public function getDivide(Account $account): ProtocolConnectInterface
    {
        /** @var ProtocolConnectInterface $protocol */
        $protocol = match ($account->getConnectType()) {
            ImapProtocol::name() => $this->imapProtocol,
            MicrosoftGraphApiProtocol::name() => $this->microsoftGraphApiProtocol,
        };

        return $protocol->ini($account);
    }
}
