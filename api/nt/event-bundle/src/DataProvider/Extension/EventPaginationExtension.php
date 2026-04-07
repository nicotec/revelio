<?php

namespace Nicotec\EventBundle\DataProvider\Extension;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\ArrayPaginator;
use ApiPlatform\State\Pagination\Pagination;

final class EventPaginationExtension implements EventCollectionExtensionInterface
{
    public function __construct(private Pagination $pagination)
    {
    }

    public function getResult(array $collection, string $resourceClass, Operation $operationName = null, array $context = []): iterable
    {
        [, $offset, $itemPerPage] = $this->pagination->getPagination($operationName, $context);

        return new ArrayPaginator($collection, $offset, $itemPerPage);
    }

    public function isEnabled(string $resourceClass = null, Operation $operationName = null, array $context = []): bool
    {
        return $this->pagination->isEnabled($operationName, $context);
    }
}
