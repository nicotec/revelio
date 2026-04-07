<?php

namespace Nicotec\EmailingBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\EmailMarketing\InternalImap;
use Nicotec\EmailingBundle\Services\SendTask;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * @todo
 */
#[AsCommand(
    name: 'em:campaign:send',
    description: 'sending emailing',
)]
class CampaignSendCommand extends Command
{
    private InternalImap $internalImap;

    public function __construct(EntityManagerInterface $em, private SendTask $sendTask)
    {
        $this->internalImap = new InternalImap($em);

        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if ($input->getOption('client') !== 'prospection') {
            die('client ko: ' . $input->getOption('client'));
        }

        $this->sendTask->sendAuto();

        foreach ($this->sendTask->getRapports() as $rapports) {
            foreach ($rapports as $index => $rapport) {
                $output->writeln("<$index>$rapport</$index>");
            }
        }

        return 1;
    }
}
