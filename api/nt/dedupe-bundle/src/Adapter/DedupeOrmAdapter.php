<?php

namespace Nicotec\DedupeBundle\Adapter;

use Doctrine\ORM\QueryBuilder;
use Nicotec\DedupeBundle\Component\OptionsResolver;

class DedupeOrmAdapter extends AbstractDedupeAdapter
{
    /**
     * @var QueryBuilder
     */
    private $qb;
    private $class;
    private $alias;

    public function setQueryBuilder($qb): void
    {
        $this->qb = $qb;
        $this->class = $this->qb->getRootEntities()[0];
        $this->alias = $this->qb->getRootAliases()[0];
    }

    public function getArrayResult(array $attributes, OptionsResolver $optionsResolver): array
    {
        $cm = $this->getObjectManager()->getClassMetadata($this->class);

        $this->qb->select($this->alias . '.id');

        foreach ($attributes as $attribute) {
            if (!$cm->hasField($attribute)) {
                if ($cm->getAssociationTargetClass($attribute)) {
                    if ($cm->isSingleValuedAssociation($attribute)) {
                        $this->qb->addSelect('IDENTITY(' . $this->alias . '.' . $attribute . ') as ' . $attribute);

                        continue;
                    }
                }
            }

            $this->qb->addSelect($this->alias . '.' . $attribute);
        }

        if ($ab = $optionsResolver->getAttributeBasket()) {
            $this->qb->andWhere($this->alias . '.' . $ab.' = 0');
        }

        $this->qb->orderBy($this->alias . '.' . $optionsResolver->getAttributeUpdate(), 'desc');

        $results = $this->qb->getQuery()->getArrayResult();

        /**
         * @todo utiliser le Slice et getNbResults (pour le getCount() ci dessous)
         *
         * $limit = 200;
         * $adapter = new DoctrineORMAdapter($qb, true, false);
         * $nbResults = $adapter->getNbResults();
         * $nbrPages = ceil($nbResults / $limit);
         *
         * for ($i = 0; $i < $nbrPages; $i++) {
         * foreach ($adapter->getSlice($i * $limit, $limit) as $redi) {
         */

        return $results;
    }

    public function getCount(): int
    {
        return $this->qb->select('count(' . $this->alias . '.id)')->getQuery()->getSingleScalarResult();
    }
}
