<?php

namespace Nicotec\ShareholderBundle\Entity\Group;

use Gedmo\Mapping\Annotation as Gedmo;
use Nicotec\CrmBundle\Entity\Method as MT;
use Nicotec\EmailingBundle\Entity\External\NtEmailingAll;
use Nicotec\EventBundle\Entity\External\NtEventClubTrait;
use Nicotec\GeoBundle\Entity\NtGeoLocationTrait;
use Nicotec\ShareholderBundle\Entity\Method as MTE;

/**
 * @Gedmo\Loggable()
 */
trait PersonGroup
{
    use MT\PersonName;
    use MT\Email;
    use MT\Country;
    use MT\Language;
    use MT\PostalAddressAll;
    use MT\IsAddressPostalBounce;
    use MT\IsAddressPostalUnsubscribe;
    use MT\Rgpd;
    use MT\PhoneAll;
    use MT\Comment;
    use MT\IsTrash;

    use MTE\CivilityMTO;
    use MTE\PersonFunctionMTO;

    use NtEmailingAll;
    use NtEventClubTrait;
    use NtGeoLocationTrait;
}
