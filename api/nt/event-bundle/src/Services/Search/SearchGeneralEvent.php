<?php

namespace Nicotec\EventBundle\Services\Search;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr;
use Nicotec\CrmBundle\Services\Search\General\AbstractSearchGeneral;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\UserClub;

class SearchGeneralEvent extends AbstractSearchGeneral
{
    private Expr $expr;

    public function __construct(private readonly EntityManagerInterface $em)
    {
        $this->expr = $this->em->getExpressionBuilder();
    }

    public function execute(): self
    {
        $this->getEvents();
        $this->getUserClubs();

        return $this;
    }

    public function getUserClubs(): void
    {
        $userClubRep = $this->em->getRepository(UserClub::class);
        $userClubs = $userClubRep->createQueryBuilder('a')
            ->select('a.id, a.email as element, a.firstname as element2, a.lastname as element3, a.updated as updated')
            ->where($this->expr->like('a.email', $this->expr->literal('%' . $this->getText() . '%')))
            ->orWhere($this->expr->like('a.firstname', $this->expr->literal('%' . $this->getText() . '%')))
            ->setMaxResults(100)
            ->orderBy('a.dateInscription', 'DESC');

        $this->addResults('UserClubs', 100, $userClubRep, $userClubs);
    }

    public function getEvents(): void
    {
        $eventRep = $this->em->getRepository(Event::class);
        $events = $eventRep->createQueryBuilder('a')
            ->select('a.id, eventLangs.subject as element, a.updated as updated')
            ->leftJoin('a.eventLangs', 'eventLangs')
            ->where($this->expr->like('eventLangs.subject', $this->expr->literal('%' . $this->getText() . '%')))
            ->setMaxResults(100)
            ->orderBy('a.created', 'DESC');

        $this->addResults('Events', 100, $eventRep, $events);
    }
}
