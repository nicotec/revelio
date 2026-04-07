<?php

namespace Nicotec\EventBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EventBundle\Entity\Config;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\Inscription;
use Nicotec\EventBundle\Entity\Person;
use Nicotec\EventBundle\Repository\Event\EventApiRepository;
use Nicotec\EventBundle\Util\InscriptionTypeEnum;
use Symfony\Component\Intl\Languages;

class EventRepository extends ServiceEntityRepository
{
    use EventApiRepository;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function getEventsDashboard(): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.titleForYou = \'\' OR a.titleForYou IS NOT NULL')
            ->andWhere('a.dateEventStart IS NOT NULL')
            ->andWhere('a.dateEventEnd IS NOT NULL')
            ->getQuery()
            ->execute();
    }

    public function getEventsOnline(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as id')
            ->andWhere('a.isOnline = 1')
            ->andWhere('a.isArchive = 0')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getEventsInProgress(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as id')
            ->andWhere('a.isOnline = 1')
            ->andWhere('a.isArchive = 0')
            ->andWhere('a.dateInscriptionStart < :now')
            ->andWhere('a.dateEventEnd > :now')
            ->setParameter('now', date_create()->format('YmdHis'))
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getEventsPast(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as id')
            ->andWhere('a.dateEventEnd < :now')
            ->setParameter('now', date_create()->format('YmdHis'))
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getLanguagesAvailable(Event $event, string $languageInterface): array
    {
        $languagesAvailable = Languages::getNames($languageInterface);

        $config = $this->_em->getRepository(Config::class)->getConfigCurrent();

        foreach ($event->getEventLangs() as $eventLang) {
            unset($languagesAvailable[$eventLang->getLanguage()]);
        }

        $results = [];
        foreach ($languagesAvailable as $iso => $language) {
            if (!in_array($iso, $config->getLanguagesAvailable())) {
                continue;
            }

            $results[] = [
                'iso' => $iso,
                'language' => ucwords($language),
            ];
        }

        return $results;
    }

    public function isOnline(Event $event): bool
    {
        if ($event->getIsOnline()) {
            if ($event->getDateOnlineStart() && $event->getDateOnlineEnd()) {
                if ($event->getDateOnlineStart() >= date_create() && $event->getDateOnlineEnd() <= date_create()) {
                    return true;
                }
            }
        }

        return false;
    }

    public function isInscriptionOpen(Event $event): bool
    {
        if ($event->getIsInscriptionActive()) {
            if ($event->getDateInscriptionStart() && $event->getDateInscriptionEnd()) {
                if ($event->getDateInscriptionStart() >= date_create() && $event->getDateInscriptionEnd() <= date_create()) {
                    return true;
                }
            }
        }

        return false;
    }

    public function isInscriptionAvailable(Event $event): bool
    {
        if ($this->isInscriptionOpen($event)) {
            if (in_array($event->getInscriptionType(),
                [InscriptionTypeEnum::NoLimit, InscriptionTypeEnum::Link])) {
                return true;
            }

            if ($event->getInscriptionType() === InscriptionTypeEnum::Limit) {
                if ($this->getNbRemainingPlaces($event) > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    public function isEnd(Event $event): bool
    {
        return $event->getDateEventEnd() < date_create();
    }

    /**
     * Inscriptions USER restantes
     * integer ou bool
     * @todo
     */
    public function getNbRemainingPlaces(Event $event): int
    {
        $qbPersonBase = function () use ($event) {
            return $this->_em->getRepository(Person::class)->createQueryBuilder('a')
                ->select('COUNT(a.id) as total')
                ->leftJoin('a.inscriptions', 'i')
                ->andWhere('i.event = :event')
                ->setParameters([
                    'event' => $event,
                ]);
        };

        if ($this->isInscriptionOpen($event)) {
            if ($event->getIsAutomaticValidatedInscription()) {
                //no limit
                if ($event->getNbInscriptionMax() === 0) {
                    return -1;
                } else {
                    $qb = $qbPersonBase()->andWhere('i.statusInscription != :statusInscription')
                        ->andWhere('i.statusConfirmation != :statusConfirmation')
                        ->setParameters([
                            'statusInscription' => Inscription::STATUS_INSCRIPTION_VALID,
                            'statusConfirmation' => Inscription::STATUS_CONFIRMATION_NOT,
                        ]);

                    $nbRest = $event->getNbInscriptionMax() - $qb->getQuery()->getSingleScalarResult();

                    return ($nbRest < 0) ? 0 : $nbRest;
                }
            } else {
                //no limit
                if ($event->getNbPreInscriptionMax() === 0) {
                    return -1;
                } else {
                    $nbRest = $qbPersonBase()->getQuery()->getSingleScalarResult() - $event->getNbPreInscriptionMax();

                    return ($nbRest < 0) ? 0 : $nbRest;
                }
            }
        }

        return 0;
    }

    public function getPercentOccupancy(Event $event): int
    {
        if ($event->getNbInscriptionMax() > 0) {
            $nbPerson = $this->getNbInscription($event);

            return round($nbPerson * 100 / $event->getNbInscriptionMax());
        }

        return -1;
    }

    public function getNbPerson(Event $event): int
    {
        return $this->_em->getRepository(Person::class)
            ->countByEvent($event);
    }

    public function getNbPreInscription(Event $event): int
    {
        return $this->_em->getRepository(Person::class)
            ->countByEvent($event, Inscription::STATUS_INSCRIPTION_WAITING);
    }

    public function getPercentPreInscription(Event $event): int
    {
        if ($event->getNbPreInscriptionMax() > 0) {
            return round($this->getNbPreInscription($event) * 100
                / $event->getNbPreInscriptionMax(), 2);
        }

        return 0;
    }

    public function getNbInscription(Event $event): int
    {
        return $this->_em->getRepository(Person::class)
            ->countByEvent($event, Inscription::STATUS_INSCRIPTION_VALID);
    }

    public function getPercentInscription(Event $event): int
    {
        if ($event->getNbInscriptionMax() > 0) {
            return round($this->getNbInscription($event) * 100
                / $event->getNbInscriptionMax(), 2);
        }

        return 0;
    }

}
