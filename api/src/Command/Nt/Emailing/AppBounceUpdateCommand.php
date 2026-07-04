<?php

namespace App\Command\Nt\Emailing;

use App\Command\Helper\ProcessAdmin;
use Nicotec\EmailingBundle\Command\BounceUpdateCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:em:bounce:update')]
class AppBounceUpdateCommand extends Command
{
    public function __construct(private ProcessAdmin $processAdmin)
    {
        parent::__construct();
    }

    protected function configure()
    {
        $this->setDescription('provider all update');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->processAdmin
            ->setOutput($output)
            ->processAllClient(BounceUpdateCommand::getDefaultName());

        return 1;
    }
}
