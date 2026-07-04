<?php

namespace App\Command\Bdd;

use App\Command\Helper\ClientsConfig;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * php bin/console app:bdd:ini
 */
#[AsCommand(name: 'app:bdd:ini')]
class IniCommand extends Command
{
    private array $bdds;

    public function __construct(private ClientsConfig $clientsConfig)
    {
        $this->bdds = [/*'edc_config', 'fd_serveur_mail'*/];

        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Ini BDD');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $CHARACTER = 'utf8mb4'; //utf8mb4 / utf8
        $COLLATE = 'utf8mb4_unicode_ci'; //utf8mb4_unicode_ci / utf8_unicode_ci
        $con = $this->clientsConfig->setOutput($output)->bddConnection();

        foreach ($this->bdds as $bdds) {
            $con->executeQuery("CREATE DATABASE IF NOT EXISTS {$bdds} CHARACTER SET '" . $CHARACTER . "' COLLATE '" . $COLLATE . "'");
            $con->executeQuery("CREATE DATABASE IF NOT EXISTS {$bdds} CHARACTER SET 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
        }

        foreach ($this->clientsConfig->clients('all') as $client) {
            $con->executeQuery("CREATE DATABASE IF NOT EXISTS {$client->getDatabaseName()} CHARACTER SET '" . $CHARACTER . "' COLLATE '" . $COLLATE . "'");
            $con->executeQuery("CREATE USER IF NOT EXISTS '{$client->getDatabaseUser()}'@'" . $this->clientsConfig->getMysqlUserIp() . "' IDENTIFIED BY '{$client->getDatabasePassword()}'");
            $con->executeQuery("FLUSH PRIVILEGES;");

            $allBdds = array_merge([$client->getDatabaseName()], $this->bdds);

            foreach ($allBdds as $bddName) {
                if ('root' === $client->getDatabaseUser()) {
                    continue;
                }

                $con->executeQuery("GRANT ALL PRIVILEGES ON {$bddName}.* TO '{$client->getDatabaseUser()}'@'" . $this->clientsConfig->getMysqlUserIp() . "' WITH GRANT OPTION");
                $con->executeQuery("FLUSH PRIVILEGES;");
            }
        }

        return 1;
    }
}
