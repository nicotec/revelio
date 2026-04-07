<?php

namespace Nicotec\MailboxBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\Account;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'ntmb:mail:read',
    description: 'mail read',
)]
class MailReadCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function configure()
    {
        $this->addOption('account_id', null, InputOption::VALUE_OPTIONAL, 'id compte account');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $accountRepo = $this->em->getRepository(Account::class);

        if ($input->getOption('account_id')) {
            $accounts = [$accountRepo->find($input->getOption('account_id'))];
        } else {
            $accounts = $accountRepo->findAll();
        }

        foreach ($accounts as $account) {
            $protocol = $this->em->getRepository(Account::class)->getDivide($account);
            $protocol->getMessages();
        }

        return 1;
    }
}
