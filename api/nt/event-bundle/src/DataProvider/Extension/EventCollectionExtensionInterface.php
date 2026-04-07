<?php

namespace Nicotec\EventBundle\DataProvider\Extension;

use ApiPlatform\Metadata\Operation;

interface EventCollectionExtensionInterface
{
    public function getResult(array $collection, string $resourceClass, Operation $operationName = null, array $context = []): iterable;

    public function isEnabled(string $resourceClass = null, Operation $operationName = null, array $context = []): bool;
}
