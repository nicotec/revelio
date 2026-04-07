<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance\Module;

use Nicotec\CrmBundle\Core\SearchAdvance\Ast\Functions\Geo;
use Nicotec\CrmBundle\Core\SearchAdvance\InterInput;

class LocationInput extends InterInput
{
    const KEY_LATITUDE = 'latitude';
    const KEY_LONGITUDE = 'longitude';
    const KEY_RADIUS = 'radius';

    public function orm(): void
    {
        $qb = $this->getQB();
        $qb->getEntityManager()->getConfiguration()->addCustomNumericFunction('geo', Geo::class);

        $qb->andWhere('a.geoLatitude != 0 AND a.geoLatitude IS NOT NULL');
        $qb->andWhere('a.geoLongitude != 0 AND a.geoLongitude IS NOT NULL');
        $qb->andWhere('GEO(a.geoLatitude = :latitude, a.geoLongitude = :longitude) <= :radius');
        $qb->setParameter('latitude', $this->getFieldParam(self::KEY_LATITUDE));
        $qb->setParameter('longitude', $this->getFieldParam(self::KEY_LONGITUDE));
        $qb->setParameter('radius', $this->getFieldParam(self::KEY_RADIUS));
    }
}
