<?php

namespace Nicotec\DriveBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class NicotecDriveBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
