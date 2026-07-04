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

/**
 * @todo détecter l'ip du serveur ou s'execute le script
 * php bin/console app:bdd:sync --from=local --to=preprod
 * php bin/console app:bdd:sync --from=prod --to=local --client=all --bdds=edc_config,fd_serveur_mail
 */
#[AsCommand(name: 'app:bdd:sync', description: 'Backup and restore BDD')]
class SyncCommand extends Command
{
    public function __construct(private ProcessAdmin $processAdmin, private ClientsConfig $clientsConfig)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('from', null, InputOption::VALUE_OPTIONAL, 'from bdd')
            ->addOption('to', null, InputOption::VALUE_OPTIONAL, 'to bdd')
            ->addOption('bdds', null, InputOption::VALUE_OPTIONAL, 'Restore bdd edc_config,fd_serveur_mail');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        system('echo $(date) - ' . self::getDefaultName() . ' >> /tmp/test-command-cron.log');

        $helper = $this->getHelper('question');

        $this->processAdmin->setIsCron($input->getOption('cron'));
        $this->processAdmin->setOutput($output);

//        $this->pa->process('php bin/console backup-manager:backup db_prod_config local -c gzip --filename edc_config ' . $filename);

//        if (!$cn = $input->getOption('client')) {
//            $cnCQ = new ChoiceQuestion('Select all or one client :', $this->clientsConfig->getClientsName(), '');
//            $cn = $helper->ask($input, $output, $cnCQ);
//        }

        if (!$from = $input->getOption('from')) {
            $fromCQ = new ChoiceQuestion('Select the device to restore [x] ====> [ ] :', $this->clientsConfig->listEnvs(), $this->clientsConfig->prodEnv());
            $from = $helper->ask($input, $output, $fromCQ);
        }

        if (!$to = $input->getOption('to')) {
            $toCQ = new ChoiceQuestion('Select the device to restore [ ] ====> [x]:', $this->clientsConfig->listEnvs(), $this->clientsConfig->localEnv());
            $to = $helper->ask($input, $output, $toCQ);
        }

        $bdds = $input->getOption('bdds') ? ' --bdds=' . $input->getOption('bdds') : null;

        $backups = [];
        $restores = [];

        $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

        foreach ($this->clientsConfig->clients($cn) as $client) {
            if ($client->isValid()) {
                $backups[] = 'php bin/console app:bdd:backup --client=' . $client->getName() . ' --from=' . $from;
                $restores[] = 'php bin/console app:bdd:restore --client=' . $client->getName() . ' --from=local --to=' . $to . ' --last';
            }
        }

        if ($bdds) {
            $backups[] = 'php bin/console app:bdd:backup --from=' . $from . $bdds;
            $restores[] = 'php bin/console app:bdd:restore --from=local --to=' . $to . ' --last' . $bdds;
        }

        foreach ($backups as $backup) {
            $this->processAdmin->process($backup);
        }

        foreach ($restores as $restore) {
            $this->processAdmin->process($restore);
        }

        return 1;
    }
}
