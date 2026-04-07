<?php

namespace Nicotec\EmailingBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Services\EmailMarketingSelect;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * php bin/console em:bounce:update --update --client=loreal --delete
 */
#[AsCommand(
    name: 'em:bounce:update',
    description: 'domain bounce update',
)]
class BounceUpdateCommand extends Command
{
    public function __construct(private readonly EntityManagerInterface $em,
                                private readonly EmailMarketingSelect   $emailMarketingSelect,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('get', null, InputOption::VALUE_NONE, 'get api bounce')
            ->addOption('update', null, InputOption::VALUE_NONE, 'update bounce')
            ->addOption('delete', null, InputOption::VALUE_NONE, 'delete bounce');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var Domain[] $domains */
        $domains = $this->em->getRepository(Domain::class)->findAll();

        $delete = $input->getOption('delete');
 
        foreach ($domains as $domain) {
            $emailMarketing = $this->emailMarketingSelect->getInstance($domain, $output);

            $output->writeln('<info>EmailMarketing name: ' . $domain->getName() . '</info>');

            if ($input->getOption('get') && !$input->getOption('update')) {
                $emailMarketing->getBounces();
                $emailMarketing->getComplaints();
            }

            if ($input->getOption('update')) {
                $emailMarketing->updateDomain();
                $emailMarketing->updateBounces($delete);
                $emailMarketing->updateComplaints($delete);
            }
        }

        return 1;
    }
}
