<?php

namespace App\Command\Migration;

use App\Command\Helper\ClientsConfig;
use App\Command\Helper\ProcessAdmin;
use Doctrine\ORM\EntityManager;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'mig:all')]
abstract class MigrationAllCommand extends Command
{
    private $cn;
    /** @var EntityManager $omOld */
    private $omOld;
    /** @var EntityManager $om */
    private $om;
    private $kernel;
    private $clientsConfig;
    private $pa;

    public function __construct(string $cn, ManagerRegistry $registry, KernelInterface $kernel, ProcessAdmin $processAdmin, ClientsConfig $clientsConfig)
    {
        $this->cn = $cn;
        $this->omOld = $registry->getManager('old');
        $this->om = $registry->getManager();
        $this->kernel = $kernel;
        $this->clientsConfig = $clientsConfig;
        $this->pa = $processAdmin;

        parent::__construct();
    }

    protected function configure()
    {
        $this->setDescription('all migration');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->pa->setOutput($output);

        $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

        foreach ($this->clientsConfig->clients($cn) as $client) {
            $clientCommand = ' --client=' . $client->getName() . ' --env=' . $input->getOption('env');
            $this->pa->process('php bin/console app:deploy' . $clientCommand);

            if ($this->pa->isProcessOk()) {
                $this->pa->process('php bin/console mig:crm' . $clientCommand);
            } else {
                $output->writeln('<error>Client migration KO: ' . $this->pa->getCommand() . '</error>');
            }

            if ($this->pa->isProcessOk()) {
                $this->pa->process('php bin/console mig:event' . $clientCommand);
            } else {
                $output->writeln('<error>Client migration KO: ' . $this->pa->getCommand() . '</error>');
            }

            if ($this->pa->isProcessOk()) {
                $this->pa->process('php bin/console mig:mb' . $clientCommand);
            } else {
                $output->writeln('<error>Client migration KO: ' . $this->pa->getCommand() . '</error>');
            }

            if ($this->pa->isProcessOk()) {
                $this->pa->process('php bin/console mig:ems' . $clientCommand);
            } else {
                $output->writeln('<error>Client migration KO: ' . $this->pa->getCommand() . '</error>');
            }

            if ($this->pa->isProcessOk()) {
                $this->pa->process('php bin/console mig:emc' . $clientCommand);
            } else {
                $output->writeln('<error>Client migration KO: ' . $this->pa->getCommand() . '</error>');
            }

            if ($this->pa->isProcessOk()) {
                $output->writeln('<fg=yellow;bg=green>Client migration ok: ' . $client->getName() . '</>');
            }
        }

        return 1;
    }
}
