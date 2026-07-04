<?php

namespace App\Command\Bdd;

use App\Command\Helper\ClientsConfig;
use App\Command\Helper\ProcessAdmin;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 * php bin/console app:bdd:restore --from=local --to=prod2
 * php bin/console app:bdd:restore --from=prod --to=prod2
 * php bin/console app:bdd:restore --from=prod --to=local
 * php bin/console app:bdd:restore --from=prod --to=local --client=all
 * php bin/console app:bdd:restore --from=prod --to=local --client=adp
 * php bin/console app:bdd:restore --from=backup --to=local --client=cnp
 */
#[AsCommand(name: 'app:bdd:restore')]
class RestoreCommand extends Command
{
    private $kernel;
    private $pa;
    private $clientsConfig;
    private $con;

    public function __construct(KernelInterface $kernel, ProcessAdmin $processAdmin, ClientsConfig $clientsConfig)
    {
        $this->kernel = $kernel;
        $this->pa = $processAdmin;
        $this->clientsConfig = $clientsConfig;
        $this->con = $this->clientsConfig->bddConnection();

        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('from', null, InputOption::VALUE_OPTIONAL, 'from bdd')
            ->addOption('to', null, InputOption::VALUE_OPTIONAL, 'to bdd')
            ->addOption('bdds', null, InputOption::VALUE_OPTIONAL, 'Restore bdd edc_config,fd_serveur_mail')
            ->addOption('last', null, InputOption::VALUE_NONE, 'last auto backup restore')
            ->setDescription('Restore BDD');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $helper = $this->getHelper('question');

        $this->pa->setIsCron($input->getOption('cron'));
        $this->pa->setOutput($output);

        $this->pa->process('php bin/console app:bdd:ini');

//        if (!$cn = $input->getOption('client')) {
//            $cnCQ = new ChoiceQuestion('Select all or one client :', $this->clientsConfig->getClientsName(), '');
//            $cn = $helper->ask($input, $output, $cnCQ);
//        }

        if (!$from = $input->getOption('from')) {
            $fromCQ = new ChoiceQuestion('Select the device to restore [x] ====> [ ] :', $this->clientsConfig->listEnvs(), $this->clientsConfig->localEnv());
            $from = $helper->ask($input, $output, $fromCQ);
        }

        if (!$to = $input->getOption('to')) {
            $toCQ = new ChoiceQuestion('Select the device to restore [ ] ====> [x]:', $this->clientsConfig->listEnvs(), $this->clientsConfig->localEnv());
            $to = $helper->ask($input, $output, $toCQ);
        }

        if (!$last = $input->getOption('last')) {
            $lastCQ = new ConfirmationQuestion('Restore the latest backup from "' . $from . '" => "' . $to . '" [yes/NO] : ', false);
            $last = $helper->ask($input, $output, $lastCQ);
        }

        $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

        foreach ($this->clientsConfig->clients($cn) as $client) {
            if ($client->isValid()) {
                if (!$last) {
                    $backupCQ = new ChoiceQuestion('Select backup', $client->lastSaves(50), 0);
                    $backupAsk = $helper->ask($input, $output, $backupCQ);
                } else {
                    $backupAsk = $client->lastSave();
                }

                $filename = $client->getDatabaseName() . '/' . $backupAsk;

                $this->pa->process('php bin/console backup-manager:restore --client=' . $client->getName()
                    . ' db_' . $to . ' local ' . $filename . ' -c gzip');

                $output->writeln('<comment>BDD SYNC : ' . $client->getDatabaseName() . '</comment>');
            }
        }

        if ($input->getOption('bdds')) {
            foreach (explode(',', $input->getOption('bdds')) as $bddName) {
                $this->pa->process('php bin/console backup-manager:restore'
                    . ' db_' . $to . '_' . $bddName . ' local ' . $this->clientsConfig->lastSave($bddName) . ' -c gzip');
            }
        }

        return 1;
    }
}
