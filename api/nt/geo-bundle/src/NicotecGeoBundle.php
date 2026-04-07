<?php

namespace Nicotec\GeoBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecGeoBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
