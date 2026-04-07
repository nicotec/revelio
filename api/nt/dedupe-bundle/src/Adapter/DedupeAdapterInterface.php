<?php

namespace Nicotec\DedupeBundle\Adapter;

use Nicotec\DedupeBundle\Component\OptionsResolver;

interface DedupeAdapterInterface
{
    public function setQueryBuilder($qb): void;

    public function getArrayResult(array $attributes,  OptionsResolver $optionsResolver): array;

    public function getCount(): int;
}
