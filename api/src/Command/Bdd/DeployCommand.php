<?php

namespace App\Command\Bdd;

use App\Command\Helper\ClientsConfig;
use App\Command\Helper\ProcessAdmin;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'app:deploy')]
class DeployCommand extends Command
{
    private $kernel;
    private $pa;
    private $clientsConfig;

    public function __construct(KernelInterface $kernel, ProcessAdmin $processAdmin, ClientsConfig $clientsConfig)
    {
        $this->kernel = $kernel;
        $this->pa = $processAdmin;
        $this->clientsConfig = $clientsConfig;

        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('complete', null, InputOption::VALUE_NONE, 'name device backup bdd')
            ->addOption('ccc', null, InputOption::VALUE_NONE, 'clear cache')
            ->setDescription('Deploy BDD');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $complete = $input->getOption('complete') ? ' --complete' : false;

        $this->pa->setOutput($output);
        $this->pa->process('php bin/console app:bdd:ini');

        $cn = $input->getOption('all') ? 'all' : $input->getOption('client');

        foreach ($this->clientsConfig->clients($cn) as $client) {
            if ($input->getOption('ccc')) {
                $this->pa->process('rm -R ' . $this->kernel->getProjectDir() . '/var/cache/' . $client->getName() . '_dev');
            }

            $this->pa->process('php bin/console doctrine:schema:update --client='
                . $client->getName() . ' --dump-sql --force' . $complete);
        }

//        $helper = $this->getHelper('question');
//
//        $question1 = new ConfirmationQuestion('composer update (y/n) [n] ? ', false);
//        $r1 = $helper->ask($input, $output, $question1);
//
//        $question2 = new ConfirmationQuestion('app:doctrine:schema:update (y/n) [n] ? ', false);
//        $r2 = $helper->ask($input, $output, $question2);
//
//        $question3 = new ChoiceQuestion('yarn encore ? ', ['no', 'dev', 'prod'], 'no');
//        $r3 = $helper->ask($input, $output, $question3);
//
//        $this->processAdmin->process('git pull');
//
//        if ($r3 !== 'no') {
//            $this->processAdmin->process('yarn');
//
//            if ($r3 == 'prod') {
//                $this->processAdmin->process('yarn encore prod');
//            } elseif ($r3 == 'dev') {
//                $this->processAdmin->process('yarn encore dev');
//            }
//        }

//        if ($r1) {
//            $this->processAdmin->process('composer update');
//        }

//        if ($r2) {
//        }

//        $this->processAdmin->process('rm -R ' . $this->kernel->getProjectDir() . '/var/' . $client->getName() . '_prod/*');

        return 1;
    }
}
