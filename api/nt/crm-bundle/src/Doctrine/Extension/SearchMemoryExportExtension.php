<?php

namespace Nicotec\CrmBundle\Doctrine\Extension;

use ApiPlatform\Doctrine\Orm\Extension\QueryCollectionExtensionInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;
use Nicotec\CrmBundle\Services\Search\SearchMemoryExport;
use Nicotec\EmailingBundle\Doctrine\Filter\EmailValidFilter;

final class SearchMemoryExportExtension implements QueryCollectionExtensionInterface
{
    public function __construct(private SearchMemoryExport $searchMemoryExport)
    {
    }

    public function applyToCollection(QueryBuilder $queryBuilder, QueryNameGeneratorInterface $queryNameGenerator, string $resourceClass, Operation $operation = null, array $context = []): void
    {
        if (isset($context['filters'][EmailValidFilter::FILTER_NAME])) {
            $this->searchMemoryExport->saveDql(EmailValidFilter::FILTER_NAME, $resourceClass, $queryBuilder->getDQL());
        }
    }
}
