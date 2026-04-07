<?php
namespace Nicotec\GeoBundle\Filter\Country;

class FRFilter implements CountryFilterInterface
{
    public static function locality($locality)
    {
        return str_ireplace([
            'SAINT ',
            'SAINTE ',
            ' CEDEX',
        ], [
            'ST ',
            'STE ',
            '',
        ],
            $locality);
    }

    public static function isDistrict($locality)
    {
        if (in_array($locality, ['LYON', 'MARSEILLE', 'PARIS'])) {
            return true;
        }

        return false;
    }
}