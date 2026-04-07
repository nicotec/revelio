<?php

namespace Nicotec\EmailingBundle\Util;

enum CampaignStateEnum: int
{
    case IN_CONSTRUCTION = 10;
    case MUST_BE_SENT_FORCE = 11;
    case MUST_BE_SENT = 12;
    case SEND_ON_PAUSE = 13;
    case SEND_IS_PROGRESS = 14;
    case HAS_BEEN_SENT = 15;
}
