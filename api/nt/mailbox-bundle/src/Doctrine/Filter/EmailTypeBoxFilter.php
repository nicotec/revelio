<?php

namespace Nicotec\MailboxBundle\Doctrine\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;
use Nicotec\MailboxBundle\Entity\Email;

final class EmailTypeBoxFilter extends AbstractFilter
{
    protected function filterProperty(string $property, $value, QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, Operation $operation = null, array $context = []): void
    {
        if ($this->isPropertyEnabled($property, $resourceClass)
            && !$this->isPropertyMapped($property, $resourceClass)) {

            $this->getManagerRegistry()->getRepository(Email::class)->addQueryByTypeBox($queryBuilder, $value);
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
