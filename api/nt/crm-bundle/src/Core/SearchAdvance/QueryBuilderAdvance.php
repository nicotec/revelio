<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr;
use Doctrine\ORM\QueryBuilder;

class QueryBuilderAdvance
{
    const QB_ALIAS = 'a';

    private string $entityName;
    private ?QueryBuilder $qb = null;

    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function getEntityName(): string
    {
        return $this->entityName;
    }

    public function setEntityName(string $entityName): void
    {
        $this->entityName = $entityName;
    }

    public function getQB(): QueryBuilder
    {
        if (!$this->qb) {
            $this->qb = $this->em->getRepository($this->entityName)->createQueryBuilder(self::QB_ALIAS);
        }

        return $this->qb;
    }

    public function getExpr(): Expr
    {
        return $this->getQB()->expr();
    }

    public function getAlias(): string
    {
        return $this->getQB()->getRootAliases()[0];
    }

    public function count(): int
    {
        return $this->getQB()->select('count(a.id)')->getQuery()->getSingleScalarResult();
    }

    public function paginator($page = 1, $limit = 25): array
    {
        if ($limit >= 100) {
            $limit = 100;
        }

        $count = $this->count();

        $pageMax = ceil($count / $limit);

        if ($page > $pageMax) {
            $page = $pageMax;
        }

        return $this->getQB()
            ->setMaxResults($limit)
            ->setFirstResult(($page * $limit) - $limit)
            ->getQuery()
            ->getArrayResult();
    }
}
