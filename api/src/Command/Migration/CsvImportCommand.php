<?php

namespace App\Command\Migration;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Bounce;
use SplFileObject;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(name: 'mig:csv:bounce')]
class CsvImportCommand extends Command
{
    private EntityManagerInterface $em;

    public function __construct(ManagerRegistry $registry, private KernelInterface $kernel)
    {
        $this->em = $registry->getManager();

        parent::__construct();
    }


    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $filename = $this->kernel->getProjectDir() . '/src/Command/Migration/loreal_bounce_02-07-2022.csv';

        $sfo = new SplFileObject($filename);
        $sfo->setFlags(SplFileObject::READ_CSV | SplFileObject::READ_AHEAD | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);
        $sfo->setCsvControl(';');

        $a = 0;
        $newDataLines = [];
        foreach ($sfo as $key => $data) {
            if ($key === 0) {
                continue;
            }

            $bounce = $this->em->getRepository(Bounce::class)->find($data[0]);

            if (!$bounce) {
                $bounce = new Bounce();
                $this->em->persist($bounce);
            }

//            var_dump($data);
//            die;

            $bounce
                ->setEmail($data[3])
                ->setCode($data[4])
                ->setError($data[5])
//                ->setStatusInfo($data[6])
//                ->setSubject($data[7])
//                ->setTextPlain($data[8])
//                ->setTextHtml($data[9])
                ->setDateReceived(DateTime::createFromFormat('Y-m-d H:i:s', $data[11]))
                ->setCreated(DateTime::createFromFormat('Y-m-d H:i:s', $data[16]))
                ->setUpdated(DateTime::createFromFormat('Y-m-d H:i:s', $data[17]));

            $this->em->flush();


//            var_dump($data);
//            die;
//            foreach ($data as $keyElement => $element) {
//                $newDataLines[$a][] = $element;
//
//                if ($a > 10) {
//                    break;
//                }
//            }

            $a++;
        }

//        var_dump($newDataLines);
//        die;

        return 1;
    }
}
