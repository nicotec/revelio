<?php

namespace Nicotec\CrmBundle\Services\Search\Emails;

class SearchEmails
{
    /** @var AbstractSearchEmails[] */
    private iterable $handlers;

    public function __construct(iterable $handlers)
    {
        $this->handlers = $handlers;
    }

    public function getResults(?string $text): array
    {
        $emails = [];

        foreach ($this->handlers as $handler) {
            $handler->ini($text);

            if($results = $handler->getResults()){
                $emails[] = $results;
            }
        }

        return $emails;
    }
}
