<?php

namespace Nicotec\MailboxBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecMailboxBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
