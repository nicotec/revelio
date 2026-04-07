<?php

namespace Nicotec\EventBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecEventBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
