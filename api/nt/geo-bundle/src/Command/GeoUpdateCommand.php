<?php

namespace Nicotec\GeoBundle\Command;

use Nicotec\GeoBundle\Services\GeoBuilder;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\MailerInterface;

#[AsCommand(
    name: 'nicotec:geo:update',
    description: 'Update (latitude, longitude) geolocation',
)]
class GeoUpdateCommand extends Command
{
    private $kernel;
    private $mailer;
    private $geoBuilder;
    private $ntGeoRapport;
    private $ntGeoModelLocations;

    public function __construct(KernelInterface $kernel, MailerInterface $mailer, GeoBuilder $geoBuilder, array $ntGeoRapport, array $ntGeoModelLocations)
    {
        $this->kernel = $kernel;
        $this->mailer = $mailer;
        $this->geoBuilder = $geoBuilder;
        $this->ntGeoRapport = $ntGeoRapport;
        $this->ntGeoModelLocations = $ntGeoModelLocations;

        parent::__construct();
    }

    protected function configure()
    {
        $this
            ->addOption('model', null, InputOption::VALUE_OPTIONAL, 'Un seul "model" au lieu des noms dans le fichier "nicotec_geo.model_locations.name"')
            ->addOption('memory', null, InputOption::VALUE_NONE, 'geo uniquement à partir de la table sans appel à l api')
            ->addOption('debug', null, InputOption::VALUE_NONE, 'affiche le debogage')
            ->addOption('reset', null, InputOption::VALUE_NONE, 'Reset the errors locations');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if ($input->getOption('model')) {
            $modelNames = [$input->getOption('model')];
        } else {
            $modelNames = array_keys($this->ntGeoModelLocations);
        }

        $bodyRapports = [];
        $bodyRapports[] = 'Env: ' . $this->kernel->getEnvironment();

        foreach ($modelNames as $modelName) {
            $output->writeln('<comment>Model: ' . $modelName . '</comment>');

            $nl = $this->geoBuilder->createNamedLocation($modelName);

            if ($input->getOption('memory')) {
                $nl->inMemoryOnly();
            }

            if ($input->getOption('debug')) {
                $nl->setIsActiveDebug(true);
            }

            if ($input->getOption('reset')) {
                $helper = $this->getHelper('question');
                $question = new ConfirmationQuestion('WARNING: Reset all location on "' . $modelName . '" ? (y/n) [n]: ', false, '/^(y)/i');

                if (!$helper->ask($input, $output, $question)) {
                    $output->writeln('<info>--STOP--</info>');

                    return false;
                }

                $nl->setResetErrorLocation();
            }

            $rapport = $nl->execute($output);

            $bodyRapports[] = '';
            $bodyRapports[] = '------------' . $modelName;
//            $bodyRapports[] = '- RAPPORT: ' . ($rapport['key'] + 1) . '/' . $rapport['nbResult'];
            $bodyRapports[] = '- OK: ' . $rapport['ok'] . '/' . $rapport['nbResult'];
            $bodyRapports[] = '- KO: ' . $rapport['notOk'] . '/' . $rapport['nbResult'];

            $output->writeln($bodyRapports);
        }

        $output->writeln('<info>--END--</info>');

        if ($this->ntGeoRapport['is_send']) {
            $this->sendRapport($bodyRapports);
        }

        return 1;
    }

    /**
     * @todo faire un seul rapport
     */
    protected function sendRapport($bodyRapports)
    {
        $email = (new TemplatedEmail())
            ->from($this->ntGeoRapport['from'])
            ->to($this->ntGeoRapport['to'])
//            ->cc(...$this->getAddress($es->getCcs()))
//            ->bcc(...$this->getAddress($es->getBccs()))
//            ->replyTo(...$this->getAddress($es->getReplyTo()))
//            ->priority($es->getPriority())
            ->subject($this->ntGeoRapport['subject'] . ' ' . date('d-m-Y'))
            ->html(implode('<br>', $bodyRapports))
//            ->text($es->getTextPlain())
//            ->context($this->emailContext->all());
;
//        $msg = new \Swift_Message();
//        $msg->setSubject($this->ntGeoRapport['subject'] . ' ' . date('d-m-Y'))
//            ->setFrom([
//                $this->ntGeoRapport['from'],
//            ])
//            ->setTo([
//                $this->ntGeoRapport['to'],
//            ])
//            ->setBody(implode('<br>', $bodyRapports), 'text/html');

        $this->mailer->send($email);
    }
}
