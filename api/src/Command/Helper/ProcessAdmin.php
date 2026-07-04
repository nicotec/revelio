<?php

namespace App\Command\Helper;

use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Process\Exception\RuntimeException;
use Symfony\Component\Process\Process;

class ProcessAdmin
{
    const OK = 'ok';

    private OutputInterface $output;
    private bool $isCron = false;
    private bool $isProcessOk = false;
    private string $command;

    public function __construct(private KernelInterface $kernel,
                                private LoggerInterface $cronLogger,
                                private ClientsConfig $clientsConfig,
    )
    {
    }

    public function setOutput(OutputInterface $output): self
    {
        $style = new OutputFormatterStyle('black', 'yellow');
        $output->getFormatter()->setStyle('system', $style);

        $this->output = $output;

        return $this;
    }

    public function setIsCron(bool $isCron = false): self
    {
        $this->isCron = $isCron;

        return $this;
    }

    public function isProcessOk(): bool
    {
        return $this->isProcessOk;
    }

    public function getCommand(): string
    {
        return $this->command;
    }

    private function commandFilter(string $command)
    {
        return str_replace([
            'php',
            'bin/console'
        ], [
            '/usr/local/bin/php',
            $this->kernel->getProjectDir() . '/bin/console',
        ], $command);
    }

    public function processPhp(string $clientName, string $command, $forceSystem = false): void
    {
        $this->process('php bin/console ' . $command . ' --client=' . $clientName, $forceSystem);
    }

    public function processAllClient(string $command, $forceSystem = false): void
    {
        foreach ($this->clientsConfig->clients() as $client) {
            $this->processPhp($client->getName(), $command, $forceSystem);
        }
    }

    public function process(string $command, $forceSystem = false): void
    {
        $this->isProcessOk = false;
        $this->command = $command;

        system('echo $(date): process / ' . $command . ' >> /tmp/test-command-cron.log');

        $this->output?->writeln('<system>' . $command . '</system>');

        if ($this->cronLogger) {
            $this->cronLogger->debug($command);
        }

        $cf = $this->commandFilter($command);

        if ($this->isCron) {
            system($cf . ' --cron');
        } elseif ($forceSystem) {
            system($cf);
        } else {
            $cc = explode(' ', $cf);
            $cc[] = '-vv';

            $process = new Process($cc);
            $process->setTimeout(0);

            try {
                $process->setTty(true);
            } catch (RuntimeException $e) {
                echo 'Exception reçue : ', $e->getMessage(), "\n";
            }

            $process->run();

            if ($process->getExitCode() === 1) {
                $this->isProcessOk = true;
            }

            $this->output?->writeln('');
        }
    }
}
