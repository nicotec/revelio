<?php

namespace Nicotec\DedupeBundle\Command;

use Nicotec\DedupeBundle\Mapper\ProfileConfig;
use Nicotec\DedupeBundle\Services\DedupeLocale;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'dedupe:profile:execute',
    description: 'Mise en cache des profils de dédoublonnage',
)]
class ProfileCommand extends Command
{
    public function __construct(private ?DedupeLocale $dedupeLocale = null)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        foreach ($this->dedupeLocale->getModelConfigs() as $modelConfig) {
            /* @var $profileConfig ProfileConfig */
            foreach ($modelConfig->getProfileMapper()->getProfileConfigs() as $profileConfig) {
                foreach ($modelConfig->getQuerys() as $queryName => $query) {
//                    $dedupe->getResultsByModel($modelConfig->getName(), $profileConfig->getName(), $queryName);
                }
            }
        }

        $output->writeln('<success>Fin du script</success>');

        return 1;
    }
}
