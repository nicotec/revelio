<?php

namespace Nicotec\EmailingBundle\Entity\External;

trait NtEmailingAll
{
    use NtEmailingEmailAuthorized;
    use NtEmailingCampaigns;
    use NtEmailingSubscriptions;
    use NtEmailingBounce;
}
