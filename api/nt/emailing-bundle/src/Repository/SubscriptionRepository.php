<?php

namespace Nicotec\EmailingBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\External\NtEmailingSubscriptions;
use Nicotec\EmailingBundle\Entity\Subscription;
use Nicotec\EmailingBundle\Util\TraitDetect;
use Symfony\Component\DependencyInjection\Container;

class SubscriptionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Subscription::class);
    }

    /**
     * @return array|Subscription[]
     */
    public function findByTable(?string $tablesRestriction): ?array
    {
        if ($tablesRestriction) {
            $qb = $this->createQueryBuilder('a');
            $qb->andWhere($qb->expr()->like('a.tablesRestriction',
                $qb->expr()->literal('%' . $tablesRestriction . '%')))
                ->getQuery()
                ->execute();
        }

        return null;
    }

    /**
     * @return array|Subscription[]
     */
    public function findInverseByTable(?string $tablesRestriction): ?array
    {
        $qb = $this->createQueryBuilder('a');

        if ($tablesRestriction) {
            $qb->andWhere($qb->expr()->notLike('a.tablesRestriction',
                $qb->expr()->literal('%' . $tablesRestriction . '%')));
        }
        $qb->getQuery()
            ->execute();

        return null;
    }

    /**
     * @return Subscription[]
     */
    public function hydrateAll(): array
    {
        return $this->createQueryBuilder('a')
            ->select('a,b')
            ->leftJoin('a.subscriptionLangs', 'b')
            ->getQuery()
            ->getArrayResult();
    }

    public function countSum(): array
    {
        $entities = $this->_em->getConfiguration()->getMetadataDriverImpl()->getAllClassNames();
        $btd = new TraitDetect();

        $allClasses = [];
        foreach ($entities as $entity) {
            if ($btd->isClassUses(NtEmailingSubscriptions::class, $entity)) {
                $allClasses[] = $entity;
            }
        }

        $sum = [];
        $total = 0;
        foreach ($allClasses as $class) {
            $entityName = Container::underscore(substr(strrchr($class, "\\"), 1));
            $conn = $this->_em->getConnection();
            $classSubscription = $class . 'Subscription';

            foreach ($this->findAll() as $sub) {
                $qb = $conn->createQueryBuilder();
                $result = $qb->select('COUNT(*) as total')
                    ->from($entityName . "_subscription")
//                    ->from($classSubscription)
                    ->where('subscription_id = :subscription_id')
                    ->setParameter('subscription_id', $sub->getId())
                    ->executeQuery();

                $count = $result->fetchOne();

                $total += $count;
//                $result= $qb->execute();
//                $sql = "SELECT count(*) as total FROM app_" . $entityName . "_subscription WHERE subscription_id = :subscription_id";
//                $stmt = $conn->prepare($sql);
//                $stmt->bindValue('subscription_id', $sub->getId());
//                $stmt->executeQuery();
//                $count = $stmt->fetchOne();

//               $result= $qb->execute();
//                var_dump($result->fetchOne());
//                die;

                if (isset($sum[(string)$sub->getId()])) {
                    $sum[(string)$sub->getId()] += (int)$count;
                } else {
                    $sum[(string)$sub->getId()] = (int)$count;
                }
            }
        }

        $sum['total'] = $total;

        return $sum;
    }
}
