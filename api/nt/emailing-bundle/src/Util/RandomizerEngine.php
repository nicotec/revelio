<?php

namespace Nicotec\EmailingBundle\Util;

use Symfony\Component\String\ByteString;

class RandomizerEngine
{
    public static function getSlug($length = 10): string
    {
        return ByteString::fromRandom($length);
    }
}
