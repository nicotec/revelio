<?php

namespace Nicotec\EventBundle\Repository\Event;

use Doctrine\ORM\EntityManager;
use JetBrains\PhpStorm\ArrayShape;
use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Entity\EventCat;

trait EventApiRepository
{
    /** @var EntityManager */
    protected $_em;

    #[ArrayShape(['count' => "int", 'events' => "object"])]
    public function search(int     $page = 1,
                           int     $limit = 25,
                           ?string $dateEventStart = null,
                           ?string $dateEventEnd = null,
                           ?int    $category = null,
                           ?string $language = null,
                           ?string $search = null): array
    {
        if ($limit > 100) {
            $limit = 25;
        }

        $qb = $this->_em->getRepository(Event::class)->createQueryBuilder('a')
            ->select('a, eventCat, eventLangs')
            ->leftJoin('a.eventCat', 'eventCat')
            ->leftJoin('a.eventLangs', 'eventLangs')
            ->andWhere('a.isActive = 1');

        $expr = $qb->expr();

        $qb->andWhere($expr->orX()
            ->add($expr->andX()
                ->add($expr->isNull('a.dateOnlineStart'))
                ->add($expr->isNull('a.dateOnlineEnd'))
            )
            ->add($expr->andX()
                ->add('a.dateOnlineStart >= :dateNow')
                ->add('a.dateOnlineEnd <= :dateNow')
            )
        );

        $qb->setParameter('dateNow', date_create())
            ->orderBy('a.dateEventStart', 'desc');

        if ($category) {
            $eventCat = $this->_em->getRepository(EventCat::class)->find($category);

            $qb->andWhere('a.eventCat = :category')
                ->setParameter('category', $eventCat);
        }

        if ($language) {
            $qb->andWhere('eventLangs.language = :language')
                ->setParameter('language', $language);
        }

        if ($search) {
            $orTxt = $qb->expr()->orX()
                ->add('eventLangs.subject LIKE :search')
                ->add('eventLangs.textHtml LIKE :search');
            $qb
                ->andWhere($orTxt)
                ->setParameter('search', '%' . $search . '%');
        }

        if ($dateEventStart) {
            $qb->andWhere('a.dateEventStart >= :dateEventStart')->setParameter('dateEventStart', date_create($dateEventStart));
        }

        if ($dateEventEnd) {
            $qb->andWhere('a.dateEventStart <= :dateEventEnd')->setParameter('dateEventEnd', date_create($dateEventEnd));
        }

        $qbCount = clone $qb;
        $qbCount->select('COUNT(a.id)');
        $count = $qbCount->getQuery()->getSingleScalarResult();

        $qb->setMaxResults($limit);
        $qb->setFirstResult($page * $limit - $limit);

        return [
            'count' => $count,
            'events' => $qb->getQuery()->execute(),
        ];
    }
}
