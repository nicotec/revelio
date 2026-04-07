<?php

namespace Nicotec\DedupeBundle\Fusion;

use Doctrine\ORM\EntityRepository;
use DateTime;

class DedupeOrmFusion extends AbstractDedupeFusion
{
    public function toCompress($modelFirst, $modelDelete): void
    {
        $this->toCompressDoctrineDefault($modelFirst, $modelDelete);
    }

    public function repairDate(): void
    {
        $ac = $this->getAttributeCreate();
        $acUp = ucfirst($this->getAttributeCreate());
        $au = $this->getAttributeUpdate();
        $auUp = ucfirst($this->getAttributeUpdate());

        /** @var EntityRepository $entityRep */
        $entityRep = $this->om->getRepository($this->getClass());
        $entities = $entityRep->createQueryBuilder('a')
            ->select('a.id')
            ->where('
            a.' . $ac . ' IS NULL
            OR a.' . $au . ' IS NULL
            OR a.' . $ac . ' = \'\'
            OR a.' . $au . ' = \'\'
            OR a.' . $ac . ' = \'0000-00-00 00:00:00\'
            OR a.' . $au . ' = \'0000-00-00 00:00:00\'
            ')
            ->getQuery();

//        $rrr = $entities->execute();
//        echo '--DATE: ' . count($rrr);
//        die;

        $dateOld = new DateTime((date('Y') - 1) . '-01-01 00:00:00');

        $this->om->deleteLifecycleCallbacks($this->getClass());

        $a = 0;
        foreach ($entities->iterate() as $key => $entityTabRow) {
            $entityTab = $entityTabRow[$key];
            $entity = $entityRep->find($entityTab['id']);

            if (!$entity) {
                continue;
            }

//            $this->setDate($entity, $acUp, new DateTime());
//            $this->setDate($entity, $auUp, new DateTime());
//            echo('<br>***' . $key . '--' . $entityTab['id'] . ' > ' . $this->getDate($entity, $acUp, true) . ' | ' . $this->getDate($entity, $auUp, true));

            if (!$this->isDateValid($entity, $acUp) && !$this->isDateValid($entity, $auUp)
            ) {
                $this->setDate($entity, $acUp, $dateOld);
                $this->setDate($entity, $auUp, $dateOld);
            } elseif (!$this->isDateValid($entity, $acUp)) {
                $this->setDate($entity, $acUp, $this->getDate($entity, $auUp));
            } elseif (!$this->isDateValid($entity, $auUp)) {
                $this->setDate($entity, $auUp, $this->getDate($entity, $acUp));
            }

//            die('<br>***' . $this->getDate($entity, $acUp, true) . ' | ' . $this->getDate($entity, $auUp, true));

            if ($a >= 200) {
                $this->om->flush();
                $this->om->clear();

                $a = 0;
            } else {
                $a++;
            }
        }

        $this->om->flush();
        $this->om->clear();
    }

    private function getDate($entity, $key, $format = false): string|null|DateTime
    {
        /** @var DateTime $element */
        $element = $entity->{'get' . $key}();

        if (!$element) {
            return null;
        }

        if ($format) {
            return $element->format('YmdHis');
        }

        return $element;
    }

    private function isDateValid($entity, $key): bool
    {
        $dateFormat = $this->getDate($entity, $key, true);

        if (!$dateFormat || $dateFormat === '-00011130000000') {
            return false;
        }

        return true;
    }

    private function setDate($entity, $key, DateTime $date): void
    {
        $entity->{'set' . $key}($date);
    }
}
