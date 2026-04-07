<?php

namespace Nicotec\DedupeBundle\Fusion;

interface DedupeFusionInterface
{
    public function toCompress($modelFirst, $modelDelete);

    public function repairDate();
}
