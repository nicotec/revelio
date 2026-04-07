<?php

namespace Nicotec\MailboxBundle\Services\ProtocolConnect;

use Nicotec\MailboxBundle\Entity\Account;

interface ProtocolConnectInterface
{
    public static function name(): string;

    public function ini(Account $account): self;

    public function getMessages(): void;

    public function deleteMessage(string $id);
}
