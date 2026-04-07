<?php

namespace Nicotec\EventBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\Inscription;
use Nicotec\EventBundle\Entity\UserClub;

class InscriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inscription::class);
    }

    public function findByUserAndEvent(UserClub $userClub, Event $event): ?Inscription
    {
        return $this->createQueryBuilder('a')
            ->where('a.userClub = :userClub')
            ->andWhere('a.event = :event')
            ->setParameters(compact('userClub', 'event'))
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function addInscription(UserClub $userClub, Event $event): ?Inscription
    {
        $isInscriptionAvailable = $this->_em->getRepository(Event::class)->isInscriptionAvailable($event);

        if ($isInscriptionAvailable) {
            $inscription = $this->findByUserAndEvent($userClub, $event);

            if (!$inscription) {
                $inscription = new Inscription();
                $inscription->setUserClub($userClub);
                $inscription->setEvent($event);

                $this->_em->persist($inscription);
            }

            if ($event->getIsAutomaticValidatedInscription()) {
                $inscription->setStatusInscription(Inscription::STATUS_INSCRIPTION_VALID);
                $inscription->setDateDecisionAdmin(date_create());
            } else {
                $inscription->setStatusInscription(Inscription::STATUS_INSCRIPTION_WAITING);
            }

            $inscription->setDateInscription(date_create());

            $this->_em->flush();

            return $inscription;
        }

        return null;
    }

    public function updateStatusConfirmation(UserClub $userClub, Event $event, int $statusConfirmation): void
    {
        if (!$inscription = $this->findByUserAndEvent($userClub, $event)) {
            $inscription->setStatusConfirmation($statusConfirmation);

            $this->_em->flush();
        }
    }

    public function updateStatusAfter(UserClub $userClub, Event $event, int $statusAfter): void
    {
        if (!$inscription = $this->findByUserAndEvent($userClub, $event)) {
            $inscription->setStatusAfter($statusAfter);

            $this->_em->flush();
        }
    }

    public function deleteInscription(UserClub $userClub, Event $event): void
    {
        if (!$inscription = $this->findByUserAndEvent($userClub, $event)) {
            $this->_em->remove($inscription);
            $this->_em->flush();
        }
    }

    private function countByEvent(Event $event, array $wheres = []): int
    {
        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as ids')
            ->where('a.event = :event')
            ->setParameter('event', $event);

        foreach ($wheres as $fieldName => $fieldValue) {
            $qb->andWhere('a.' . $fieldName . ' = :' . $fieldName)
                ->setParameter(
                    $fieldName, $fieldValue
                );
        }

        return $qb->getQuery()
            ->getSingleScalarResult();
    }

//    public function getNbPreInscription(Event $event): int
//    {
//        return $this->countByEvent($event, [
//            'statusInscription' => Inscription::STATUS_INSCRIPTION_ADMIN_WAITING
//        ]);
//    }
//
//    public function getPercentPreInscription(Event $event): int
//    {
//        if ($event->getNbPreInscriptionMax() > 0) {
//            return round($this->getNbPreInscription($event) * 100
//                / $event->getNbPreInscriptionMax(), 2);
//        }
//
//        return 0;
//    }
//
//    public function getNbInscription(Event $event): int
//    {
//        return $this->countByEvent($event, [
//            'statusInscription' => Inscription::STATUS_INSCRIPTION_ADMIN_VALID
//        ]);
//    }
//
//    public function getPercentInscription(Event $event): int
//    {
//        if ($event->getNbInscriptionMax() > 0) {
//            return round($this->getNbInscription($event) * 100
//            / $event->getNbInscriptionMax(), 2);
//        }
//
//        return 0;
//    }
}
