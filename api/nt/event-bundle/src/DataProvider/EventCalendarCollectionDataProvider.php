<?php

namespace Nicotec\EventBundle\DataProvider;

use ApiPlatform\Core\DataProvider\ContextAwareCollectionDataProviderInterface;
use ApiPlatform\Core\DataProvider\RestrictedDataProviderInterface;
use Nicotec\EventBundle\Entity\Event;

/** @deprecated */
class EventCalendarCollectionDataProvider /* implements ContextAwareCollectionDataProviderInterface, RestrictedDataProviderInterface */
{
    public function supports(string $resourceClass, string $operationName = null, array $context = []): bool
    {
        return Event::class === $resourceClass;
    }

    public function getCollection(string $resourceClass, string $operationName = null, array $context = []): iterable
    {
        // Retrieve the blog post collection from somewhere
        yield new Event();
    }
}
