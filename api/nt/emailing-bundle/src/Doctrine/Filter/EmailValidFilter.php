<?php

namespace Nicotec\EmailingBundle\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;

/**
 * => Nicotec\CrmBundle\Doctrine\Extension\SearchMemoryExportExtension
 */
final class EmailValidFilter extends AbstractFilter
{
    const FILTER_NAME = '__em';

    protected function filterProperty(string $property, $value, QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, Operation $operation = null, array $context = []): void
    {
        if ($property !== self::FILTER_NAME) {
            return;
        }

        if (!$value) {
            return;
        }

        if (!$this->isPropertyMapped($value, $resourceClass)) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];
        $expr = $queryBuilder->getEntityManager()->getExpressionBuilder();

        $queryBuilder
            ->andWhere($expr->isNotNull($alias . '.email'))
            ->andWhere($expr->like($alias . '.email', $expr->literal('%_@__%.__%')));

        if ($this->isPropertyMapped('ntEmIsEmailUnauthorized', $resourceClass)) {
            $queryBuilder->andWhere($alias . '.ntEmIsEmailUnauthorized = 0');
        }

        if ($this->isPropertyMapped('isTrash', $resourceClass)) {
            $queryBuilder->andWhere($alias . '.isTrash = 0');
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
