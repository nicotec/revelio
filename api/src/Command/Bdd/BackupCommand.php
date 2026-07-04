<?php

namespace App\Command\Bdd;

use App\Command\Helper\ClientsConfig;
use App\Command\Helper\ProcessAdmin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'app:bdd:backup')]
class BackupCommand extends Command
{
    private $kernel;
    private $om;
    private $pa;
    private $clientsConfig;

    public function __construct(KernelInterface $kernel, EntityManagerInterface $om, ProcessAdmin $processAdmin, ClientsConfig $clientsConfig)
    {
        $this->kernel = $kernel;
        $this->om = $om;
        $this->pa = $processAdmin;
        $this->clientsConfig = $clientsConfig;

        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('from', null, InputOption::VALUE_OPTIONAL, 'name device backup bdd')
            ->addOption('bdds', null, InputOption::VALUE_OPTIONAL, 'Restore bdd edc_config,fd_serveur_mail')
            ->addOption('limit', null, InputOption::VALUE_OPTIONAL, 'limit number backup', 50)
            ->setDescription('Backup BDD');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $helper = $this->getHelper('question');

        $this->pa->setIsCron($input->getOption('cron'));
        $this->pa->setOutput($output);

//        if (!$cn = $input->getOption('client')) {
//            $cnCQ = new ChoiceQuestion('Select all or one client :', $this->clientsConfig->getClientsName(), '');
//            $cn = $helper->ask($input, $output, $cnCQ);
//        }

        if (!$from = $input->getOption('from')) {
            $fromCQ = new ChoiceQuestion('Select the device to save :', $this->clientsConfig->listEnvs(), $this->clientsConfig->prodEnv());
            $from = $helper->ask($input, $output, $fromCQ);
        }


//        $ip = $this->clientsConfig->ip();
        $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

        foreach ($this->clientsConfig->clients($cn) as $client) {
            if ($client->isValid()) {
                $this->pa->process('php bin/console backup-manager:backup db_' . $from . ' local -c gzip --filename '
                    . $this->clientsConfig->generateFilenameSql($client->getDatabaseName()) . ' --client=' . $client->getName());
            }

            $client->saveWeek();
            $client->clean();
        }

        if ($input->getOption('bdds')) {
            foreach (explode(',', $input->getOption('bdds')) as $bddName) {
                $this->pa->process('php bin/console backup-manager:backup db_' . $from . '_' . $bddName . ' local -c gzip --filename '
                    . $this->clientsConfig->generateFilenameSql($bddName));
            }
        }

        return 1;
    }
}
