<?php

namespace Nicotec\CrmBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Nicotec\CrmBundle\Entity\State\SearchGeneralState;
use Nicotec\CrmBundle\Services\Search\General\AbstractSearchGeneral;
use Nicotec\CrmBundle\Util\AutoconfigureTagCrmEnum;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class SearchGeneralProvider implements ProviderInterface
{
    const QUERY_SEARCH = 'search';

    /**
     * @param AbstractSearchGeneral[] $handlers
     */
    public function __construct(#[TaggedIterator(AutoconfigureTagCrmEnum::SearchGeneral->value)] private iterable $handlers)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): SearchGeneralState
    {
        $searchBar = new SearchGeneralState();

        $search = '';
        if (isset($context['filters'][self::QUERY_SEARCH])) {
            $search = $context['filters'][self::QUERY_SEARCH];
        }

        if (strlen(trim($search)) > 0) {
            $searchBar->id = $search;

            foreach ($this->handlers as $handler) {
                $handler->ini($searchBar->id);

//                $searchBar->addTime($handler->getTimes());
                $searchBar->addCount($handler->count());
                $searchBar->addTitle($handler->getTitles());
                $searchBar->addEntity($handler->getEntities());
            }
        }

        return $searchBar;
    }
}
