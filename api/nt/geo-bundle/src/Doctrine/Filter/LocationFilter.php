<?php

namespace Nicotec\GeoBundle\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;

final class LocationFilter extends AbstractFilter
{
    protected function filterProperty(string $property, $value, QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, Operation $operation = null, array $context = []): void
    {
        if (!$this->isPropertyEnabled($property, $resourceClass)
            || !$this->isPropertyMapped($property, $resourceClass)) {
            return;
        }

        $params = implode('|', $value ?? '') ?? [];

        if (count($params) !== 3) {
            return;
        }

        $alias = $queryBuilder->getRootAliases()[0];

//        $parameterName = $queryNameGenerator->generateParameterName($property); // Generate a unique parameter name to avoid collisions with other filters
//        $queryBuilder
//            ->andWhere(sprintf('REGEXP(o.%s, :%s) = 1', $property, $parameterName))
//            ->setParameter($parameterName, $value);

        $queryBuilder->andWhere($alias . '.geoLatitude != 0 AND ' . $alias . '.geoLatitude IS NOT NULL')
            ->andWhere($alias . '.geoLongitude != 0 AND ' . $alias . '.geoLongitude IS NOT NULL')
            ->andWhere('GEO(' . $alias . '.geoLatitude = :geoLatitude, ' . $alias . '.geoLongitude = :geoLongitude) <= :radius')
            ->setParameter('geoLatitude', $params[0])
            ->setParameter('geoLongitude', $params[1])
            ->setParameter('radius', $params[2]);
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
