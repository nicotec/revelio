<?php

namespace Nicotec\DedupeBundle\Fusion;

class DedupeOdmFusion extends AbstractDedupeFusion
{
    public function toCompress($modelFirst, $modelDelete): void
    {
        $this->toCompressDoctrineDefault($modelFirst, $modelDelete);
    }

    public function repairDate(): void
    {
    }
}
