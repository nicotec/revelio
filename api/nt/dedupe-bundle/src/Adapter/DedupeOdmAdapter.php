<?php

namespace Nicotec\DedupeBundle\Adapter;

use Nicotec\DedupeBundle\Component\OptionsResolver;

class DedupeOdmAdapter extends AbstractDedupeAdapter implements DedupeAdapterInterface
{
    public function setQueryBuilder($qb): void
    {
        // TODO: Implement setQueryBuilder() method.
    }

    public function getArrayResult(array $attributes, OptionsResolver $optionsResolver): array
    {
        // TODO: Implement getArrayResult() method.

        /**
         * @todo utiliser le Slice et getNbResults (pour le getCount() ci dessous)
         */
    }

    public function getCount(): int
    {
        // TODO: Implement getCount() method.
    }
}
