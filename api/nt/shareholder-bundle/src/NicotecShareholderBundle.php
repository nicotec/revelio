<?php

namespace Nicotec\ShareholderBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecShareholderBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    //public static function getPrefixRoute(): ?string
    //{
    //    return '/ntsh';
    //}
}

