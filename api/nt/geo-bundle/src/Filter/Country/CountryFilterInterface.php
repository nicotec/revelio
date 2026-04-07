<?php

namespace Nicotec\GeoBundle\Filter\Country;

interface CountryFilterInterface
{
    public static function locality($locality);

    public static function isDistrict($locality);
}