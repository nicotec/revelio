<?php

namespace Nicotec\GeoBundle\Model\Traits;

trait GeoLocationTrait
{
    use GeoLocationFunctionTrait;

    protected $geoLatitude;
    protected $geoLongitude;
    protected $geoLocationAt;
    protected $geoIsPrecise = false;
    protected $geoIsDisable = false;
    protected $geoIsError = false;
    protected $geoInfo;
    protected $geoResume;
}
