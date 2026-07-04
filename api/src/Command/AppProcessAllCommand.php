<?php

namespace App\Command;

use App\Command\Helper\ProcessAdmin;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:process:all')]
class AppProcessAllCommand extends Command
{
    public function __construct(private ProcessAdmin $processAdmin)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('command all update')
            ->addOption('command', null, InputOption::VALUE_REQUIRED, 'name command');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->processAdmin
            ->setOutput($output)
            ->processAllClient($input->getOption('command'));

        return 1;
    }
}
