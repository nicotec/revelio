<?php

namespace Nicotec\MailboxBundle\Services\ProtocolConnect;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\Account;
use Nicotec\MailboxBundle\Services\Directory;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpKernel\KernelInterface;

abstract class ProtocolConnectAbstract implements ProtocolConnectInterface
{
    protected Account $account;

    public function __construct(protected EntityManagerInterface $em,
                                protected Directory              $directory,
                                protected RequestStack           $requestStack,
                                protected KernelInterface        $kernel,
                                protected LoggerInterface        $mailReadLogger,
                                protected string                 $ntMailboxStorage
    )
    {
    }

    public function ini(Account $account): self
    {
        $this->account = $account;

        return $this;
    }

    public function getSession(): Session
    {
        return $this->kernel->getContainer()->get('session');
    }

    protected function getOption($name, string $default = null): ?string
    {
        if (!isset($this->account->getConnectSetup()[$name])) {
            return $default;
        }

        return $this->account->getConnectSetup()[$name];
    }

    protected function prefixLog(string $title): string
    {
        return $this->name() . '/' . $this->account->getAddress() . '/' . $title;
    }
}
