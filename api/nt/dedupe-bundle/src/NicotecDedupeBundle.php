<?php

namespace Nicotec\DedupeBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecDedupeBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
