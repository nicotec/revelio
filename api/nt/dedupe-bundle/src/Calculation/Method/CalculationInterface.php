<?php

namespace Nicotec\DedupeBundle\Calculation\Method;

interface CalculationInterface
{
    public function addAutoSimilars(): void;
}