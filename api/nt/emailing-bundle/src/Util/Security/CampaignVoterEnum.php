<?php

namespace Nicotec\EmailingBundle\Util\Security;

/** @deprecated  */
enum CampaignVoterEnum
{
    case CAMPAIGN_CREATE;
    case CAMPAIGN_READ;
    case CAMPAIGN_EDIT;
    case CAMPAIGN_DELETE;
    case CAMPAIGN_EXPORT;
    case CAMPAIGN_RELAUNCH;
}
