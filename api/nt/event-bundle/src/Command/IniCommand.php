<?php

namespace Nicotec\EventBundle\Command;

use Nicotec\EventBundle\Services\Setup;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'ntevent:ini',
    description: 'ini event bundle',
)]
class IniCommand extends Command
{
    public function __construct(private Setup $setup)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('<comment>START ------- ' . __CLASS__ . '</comment>');

        $this->setup->ini();

        $output->writeln('<info>END ------- ' . __CLASS__ . '</info>');

        return 1;
    }
}
