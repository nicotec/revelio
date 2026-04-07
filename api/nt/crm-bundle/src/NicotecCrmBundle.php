<?php

namespace Nicotec\CrmBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecCrmBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
