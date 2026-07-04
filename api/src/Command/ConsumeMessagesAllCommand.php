<?php

namespace App\Command;

use App\Command\Helper\ClientsConfig;
use App\Command\Helper\ProcessAdmin;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:messenger:consume', description: 'Consume messages all clients')]
class ConsumeMessagesAllCommand extends Command
{
    public function __construct(private readonly ProcessAdmin  $processAdmin,
                                private readonly ClientsConfig $clientsConfig)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->processAdmin->setOutput($output);

        $cn = $input->getOption('all') ? 'all' : $input->getOption('client');
        foreach ($this->clientsConfig->clients($cn) as $client) {
            $clientCommand = ' --client=' . $client->getName() . ' --env=' . $input->getOption('env');
            $this->processAdmin->process('php bin/console messenger:consume async ' . $clientCommand);
//            if ($this->processAdmin->isProcessOk()) {
//            }
        }

        return 1;
    }
}
