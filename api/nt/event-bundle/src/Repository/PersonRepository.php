<?php

namespace Nicotec\EventBundle\Repository;

use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\Inscription;
use Nicotec\EventBundle\Entity\Person;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PersonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Person::class);
    }

    public function countByEvent(Event $event, int $statusInscription = null, array $wheres = []): int
    {
        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as ids')
            ->leftJoin('a.inscription', 'inscription')
            ->where('inscription.event = :event')
            ->setParameter(
                'event', $event
            );

        if ($statusInscription) {
            $qb->andWhere('inscription.statusInscription = :statusInscription')
                ->setParameter('statusInscription', $statusInscription);
        }

        foreach ($wheres as $fieldName => $fieldValue) {
            $qb->andWhere('a.' . $fieldName . ' = :' . $fieldName)
                ->setParameter(
                    $fieldName, $fieldValue
                );
        }

        return $qb->getQuery()
            ->getSingleScalarResult();
    }





//    public function countAvailableByEvent(Event $event): int
//    {
//        $nbPerson = $this->countByEvent($event);
//
//        return $event->getNbInscription() - $nbPerson;
//    }
}
