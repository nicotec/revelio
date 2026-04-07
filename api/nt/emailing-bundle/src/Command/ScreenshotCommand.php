<?php

namespace Nicotec\EmailingBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Process\Process;

/**
 * php bin/console em:screenshot --url="https://www.google.fr"
 */
#[AsCommand(
    name: 'em:screenshot',
    description: 'screenshot generate miniature',
)]
class ScreenshotCommand extends Command
{
    public function __construct(private readonly KernelInterface $kernel)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('url', null, InputOption::VALUE_REQUIRED, 'ex: https://www.google.fr', 'https://www.google.fr');
        $this->addOption('filename', null, InputOption::VALUE_OPTIONAL, 'ex: exemple.png', '.');
        $this->addOption('dimension', null, InputOption::VALUE_OPTIONAL, 'ex: 1600,1300', '1600,1300');
    }

    private function getFilename($name): string
    {
        return preg_replace('/[^a-zA-Z0-9]/', '_', $name);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $filename = $input->getOption('filename') !== '.' ?
            $input->getOption('filename') : $this->getFilename($input->getOption('url')) . '.png';

        $process = Process::fromShellCommandline(
            'python3 '
            . $this->kernel->getProjectDir() . '/bin/python/screenshot.py ' .
            '"' . $input->getOption('url') . '" ' .
            '"' . $this->kernel->getProjectDir() . '/public/cache/images/' . $filename . '" ' .
            '"' . $input->getOption('dimension') . '"'
        );

        $output->writeln('<info>' . $process->getCommandLine() . '</info>');

        $process->start();

        foreach ($process as $type => $data) {
            if ($process::OUT === $type) {
                echo "\nRead from stdout: " . $data;
            } else { // $process::ERR === $type
                echo "\nRead from stderr: " . $data;
            }
        }

        return 1;
    }
}
