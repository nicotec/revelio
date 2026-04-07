<?php

namespace Nicotec\CrmBundle\Entity\Method\SocialNetworkLink;

trait SocialNetworkLink
{
    use FacebookLink;
    use LinkedinLink;
    use TwitterLink;
    use ViadeoLink;
}
