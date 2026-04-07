<?php

namespace Nicotec\CrmBundle\Services\Scripts;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;

class EmailValid
{
    public function __construct(private EntityManagerInterface $om)
    {
    }

    public function qbRegex(QueryBuilder $qb)
    {
        $qb->andWhere("a.email IS NOT NULL AND a.email != ''")
            ->andWhere('REGEXP(a.email, :regexp) = false')
            ->setParameter('regexp', "^[a-zA-Z0-9][a-zA-Z0-9._-]*[a-zA-Z0-9._-]@[a-zA-Z0-9][a-zA-Z0-9._-]*[a-zA-Z0-9]\\.[a-zA-Z]{2,63}$");
    }
}
