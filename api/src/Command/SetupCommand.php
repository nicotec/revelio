<?php

namespace App\Command;

use App\Command\Helper\ProcessAdmin;
use Cron\CronBundle\Entity\CronJob;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * @todo cron
 */
#[AsCommand(name: 'app:setup')]
class SetupCommand extends Command
{
    protected array $cronTabs = [];

    public function __construct(private readonly EntityManagerInterface $em,
                                private readonly ProcessAdmin           $processAdmin)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Setup General');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->processAdmin->setOutput($output);

        $this->setCronTab('* * * * *', 'app:cron');
//        $this->setCronTab('* * * * *', AppCampaignSendCommand::getDefaultName());
//        $this->setCronTab('10,25,40,55 * * * *', AppBounceUpdateCommand::getDefaultName());


//        Ligne à supprimer mais remplacer par la vérification si le provider est bon (interne ou mailgun) si non valide
//        quand on charge la page de configuration.
//        $this->setCronTab('15 13,23 * * *', AppProviderUpdateCommand::getDefaultName());

        $this->cleanCronTabs();

        return 1;
    }

    private function setCronTab($schedule, $command)
    {
        $this->cronTabs[$command] = true;

        $cronJob = $this->em->getRepository(CronJob::class)->findOneBy(['name' => $command]);

        if (!$cronJob) {
            $cronJob = new CronJob();
            $this->em->persist($cronJob);
        }

        $cronJob->setName($command);
        $cronJob->setCommand($command);
        $cronJob->setSchedule($schedule);
        $cronJob->setDescription($command);
        $cronJob->setEnabled(true);

        $this->em->flush();
    }

    private function cleanCronTabs()
    {
        /** @var CronJob[] $cronJobs */
        $cronJobs = $this->em->getRepository(CronJob::class)->findAll();

        foreach ($cronJobs as $cronJob) {
            if (!isset($this->cronTabs[$cronJob->getName()])) {
                $this->em->remove($cronJob);
            }
        }

        $this->em->flush();
    }
}
