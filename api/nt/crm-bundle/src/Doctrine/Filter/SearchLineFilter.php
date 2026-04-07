<?php

namespace Nicotec\CrmBundle\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;

final class SearchLineFilter extends AbstractFilter
{
    protected function filterProperty(string $property, $value, QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, Operation $operation = null, array $context = []): void
    {
        if ($property !== '__sl') {
            return;
        }

        if (!$value) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $expr = $queryBuilder->getEntityManager()->getExpressionBuilder();
        $cm = $queryBuilder->getEntityManager()->getClassMetadata($resourceClass);

        $fieldNames = [];

        if (isset($cm->table['indexes'])) {
            foreach ($cm->table['indexes'] as $indexes) {
                if (isset($indexes['fields'])) {
                    foreach ($indexes['fields'] as $column) {
                        $fieldNames[] = $alias . '.' . $column;
                    }
                }
            }
        }

        $concatWs = implode(', ', $fieldNames);

        $a = 0;
        $vfs = explode(' ', $value);
        $ext = $expr->andX();

        foreach ($vfs as $vf) {
            if (strlen($vf) >= 3) {
                $a++;
                $queryBuilder->andWhere("CONCAT_WS(', ', " . $concatWs . ")" . ' LIKE ' . $expr->literal('%' . $vf . '%'));
            }
        }

        if ($a > 0) {
            $queryBuilder->andWhere($ext);
        }
    }

    /**
     * @todo
     * his function is only used to hook in documentation generators (supported by Swagger and Hydra)
     */
    public function getDescription(string $resourceClass): array
    {
        if (!$this->properties) {
            return [];
        }

        $description = [];
        foreach ($this->properties as $property => $strategy) {
            $description["$property"] = [
                'property' => $property,
                'type' => 'string',
                'required' => false,
                'swagger' => [
                    'description' => 'Filter using a regex. This will appear in the Swagger documentation!',
                    'name' => 'Custom name to use in the Swagger documentation',
                    'type' => 'Will appear below the name in the Swagger documentation',
//                    'enum' => implode(',', array_keys(EmailRepository::queryBoxParams())),
                ],
            ];
        }

        return $description;
    }
}
