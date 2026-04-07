<?php

namespace Nicotec\EmailingBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecEmailingBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
