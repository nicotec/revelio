<?php

namespace Nicotec\ChatBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecChatBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}

