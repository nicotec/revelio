<?php

namespace Nicotec\GeoBundle\Filter\Country;

class DefaultFilter implements CountryFilterInterface
{
    public static function locality($locality)
    {
        return $locality;
    }

    /**
     * ???????????? return ?????????
     */
    public static function isDistrict($locality)
    {
        return false;
    }
}