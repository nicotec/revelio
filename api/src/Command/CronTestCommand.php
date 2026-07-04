<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'app:cron')]
class CronTestCommand extends Command
{
    public function __construct(private readonly KernelInterface $kernel)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Test CRON');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $dir = $this->kernel->getProjectDir() . '/../';
        $file = 'cron_test.txt';

        $fs = new Filesystem();
        $fs->appendToFile($dir . $file, 'date: ' . date('Y-m-d H-i-s') . "\n");

        return 1;
    }
}
