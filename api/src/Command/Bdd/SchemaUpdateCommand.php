<?php

namespace App\Command\Bdd;

use App\Command\Helper\ClientsConfig;
use App\Command\Helper\ProcessAdmin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * php bin/console app:doctrine:schema:update --client=all
 */
#[AsCommand(name: 'app:doctrine:schema:update')]
class SchemaUpdateCommand extends Command
{
    /**
     * @var OutputInterface
     */
    private $output;
    private $om;
    private $pa;
    private $clientsConfig;

    public function __construct(EntityManagerInterface $om, ProcessAdmin $processAdmin, ClientsConfig $clientsConfig)
    {
        $this->om = $om;
        $this->pa = $processAdmin;
        $this->clientsConfig = $clientsConfig;

        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('app:doctrine:schema:update');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->pa->setOutput($output);
        $this->pa->setIsCron($input->getOption('cron'));
        $this->pa->process('php bin/console app:bdd:ini');

        if (strlen($input->getOption('client')) === 0) {
            $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

            foreach ($this->clientsConfig->clients($cn) as $client) {
                $this->pa->process('php bin/console app:doctrine:schema:update --client=' . $client->getName() . ' --dump-sql --force');
            }
        } else {
            $this->output = $output;

            $this->pa->setOutput($output);

            $this->sqlBefore();

            $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

            foreach ($this->clientsConfig->clients($cn) as $client) {
                $this->sqlBeforeClient();
                $this->pa->process('php bin/console doctrine:schema:update --client=' . $client->getName() . ' --dump-sql --force');
                $this->sqlAfterClient();
            }

            $this->sqlAfter();
        }


        return 1;
    }

    private function sqlBefore()
    {
//        $tables = $this->om->getConnection()->getSchemaManager()->listTableNames();
//
//        foreach ($tables as $table) {
//            $this->createNativeQuery('ALTER TABLE ' . $table . ' ENCRYPTED=YES');
//        }
    }

    private function sqlAfter()
    {
//        $geoTables = ['actionnaire', 'tpi_archive', 'f2ic', 'tpi'];
//        $dedupeTables = ['actionnaire', 'investisseur', 'tpi_archive', 'analyste', 'f2ic', 'management', 'tpi', 'journaliste'];
//        $emcTables = ['actionnaire', 'investisseur', 'tpi_archive', 'analyste', 'f2ic', 'management', 'tpi', 'journaliste'];
//
//        foreach ($geoTables as $table) {
//            $this->createNativeQuery('UPDATE ' . $table . ' SET geo_is_precise = 0 WHERE geo_is_precise IS NULL');
//            $this->createNativeQuery('UPDATE ' . $table . ' SET geo_is_disable = 0 WHERE geo_is_disable IS NULL');
//            $this->createNativeQuery('UPDATE ' . $table . ' SET geo_is_error = 0 WHERE geo_is_error IS NULL');
//        }
//
//        foreach ($dedupeTables as $table) {
//            $this->createNativeQuery('UPDATE ' . $table . ' SET dedupe_is_disable = 0 WHERE dedupe_is_disable IS NULL');
//        }
//
//        foreach ($emcTables as $table) {
//            $this->createNativeQuery('UPDATE ' . $table . ' SET em_is_bounce = 0 WHERE em_is_bounce IS NULL');
//            $this->createNativeQuery('UPDATE ' . $table . ' SET em_is_bounce_email_standby = 0 WHERE em_is_bounce_email_standby IS NULL');
//        }
    }

    private function sqlBeforeClient()
    {
    }

    private function sqlAfterClient()
    {
    }

    private function createNativeQuery($sql)
    {
        $this->output->writeln($sql);
        $this->om->getConnection()->executeQuery($sql);
    }
}
