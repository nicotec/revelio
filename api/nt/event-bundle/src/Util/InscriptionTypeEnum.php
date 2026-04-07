<?php

namespace Nicotec\EventBundle\Util;

enum InscriptionTypeEnum: int
{
    case NoLimit = 1;
    case Limit = 2;
    case Link = 3;
}
