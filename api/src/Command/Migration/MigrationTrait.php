<?php

namespace App\Command\Migration;

use Bo\MailerBundle\Entity\Campagne;
use DateInterval;
use DateTime;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\ClassMetadata as ClassMetadataOrm;
use Ramsey\Uuid\Doctrine\UuidGenerator;

trait MigrationTrait
{
    public function getFsOldRacine(): string
    {
        return '/home/nicolas/d-fdm3/var/www/html/fdm3/public/uploads/' . $this->cn;
    }

    private function getUpdateId($bn, $ne, bool $isInverse = false, array $paramOlds = [], array $params = []): null|false|int
    {
        $rOldRepo = $this->omOld->getRepository($bn);
        $rEmRepo = $this->om->getRepository($ne);

        $rOldOk = $rOldRepo->findOneBy($paramOlds, ['id' => 'asc']);
        if (null === $rOldOk) {
            return false;
        }

        $rEmOk = $rEmRepo->findOneBy($params, ['idOld' => 'desc']);

        if (null === $rEmOk) {
            $rEmOkId = 0;
        } else {
            $rEmOkId = $rEmOk->getIdOld();
        }

        if ($rOldOk->getId() >= $rEmOkId && !$isInverse) {
            $this->output->writeln($bn . '*' . $rOldOk->getId() . ' > ' . $ne . '*' . $rEmOkId);
            return $rEmOkId;
        } elseif ($rOldOk->getId() <= $rEmOkId && $isInverse) {
            $this->output->writeln($bn . '*' . $rOldOk->getId() . ' < ' . $ne . '*' . $rEmOkId);
            return $rEmOkId;
        } else {
            $this->output->writeln('<error>ERROR : ' . $bn . ' => ' . $ne . '</error>');
            die('ERROR');
        }

        return false;
    }

    private function iniElements($bn, $ne, bool $isArrayResult, bool $isInverse = false, int $start = 0, int $limit = 0, array $paramOlds = [], array $params = []): ?array
    {
        $rOldRepo = $this->omOld->getRepository($bn);
        $rEmRepo = $this->om->getRepository($ne);

        $modelNew = $rEmRepo->findOneBy($params, ['idOld' => 'desc']);

        if ($modelNew) {
            $idStart = $modelNew->getIdOld();
        } else {
            $idStart = 0;
        }

        if (!$idStart) {
            $idStart = 0;
        }

//        $key = $this->getUpdateId($bn, $ne, $isInverse, $paramOlds, $params);

        $this->resetClassMetadata($ne);

        $elementOlds = $rOldRepo->createQueryBuilder('a')

//            if (!$isInverse) {
            ->andWhere('a.id > ' . $idStart)
            ->orderBy('a.id', 'asc');
//            } else {
//                $elementOlds->where('a.id < ' . $key);
//                $elementOlds->orderBy('a.id', 'desc');
//            }

        if ($bn === Campagne::class) {
            $dateSend = new DateTime();
            $dateSend->sub(new DateInterval('P' . 370 * 3 . 'D'));

            $elementOlds->andWhere('a.dateEnvoie > ' . $dateSend->format('YmdHis'));
            $elementOlds->andWhere('a.nbrMail > 10');
            $elementOlds->andWhere('a.isTest = 0');
//            $elementOlds->setParameter('dateSend', $dateSend->format('YmdHis'));
        }

        foreach ($paramOlds as $key => $value) {
            $elementOlds->andWhere('a.' . $key . ' = :' . $key . 'value');
            $elementOlds->setParameters([$key . 'value' => $value]);
        }

        if ($isArrayResult) {
            $elementOlds->select('a.id');
        }

        if ($start) {
            $elementOlds->setFirstResult($start);
        }

        if ($limit) {
            $elementOlds->setMaxResults($limit);
        }

        $results = $elementOlds->getQuery()->execute();

        $this->output->writeln('-------$key: ' . $bn . '--' . $ne . ' > ' . $idStart . ' -- COUNT:' . count($results));
//        die($elementOlds->getQuery()->getDQL());

        return $results;
    }

    private function resetClassMetadata($ne, $setLifecycleCallbacks = true)
    {
        /** @var ClassMetadataOrm $cm */
        $cm = $this->om->getClassMetadata($ne);
        if ($setLifecycleCallbacks) {
            $cm->setLifecycleCallbacks([]);
        }
        $cm->setIdGeneratorType(ClassMetadata::GENERATOR_TYPE_CUSTOM);
        $cm->setCustomGeneratorDefinition([new UuidGenerator()]);
//        $cm->setIdGenerator(new AssignedGenerator());
    }

    private function getDateCorrect($date)
    {
        if ($date instanceof DateTime) {
            if ($date->format('Y-m-d H:i:s') == '-0001-11-30 00:00:00') {
                $d = new DateTime();
                $d->setDate(2010, 01, 01);

                return $d;
            }
        }

        return $date;
    }

}
