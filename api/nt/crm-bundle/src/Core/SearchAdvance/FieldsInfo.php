<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance;

/**
 * @todo Pas besoin d'être un service / ou alors pour ajouter des champs a des fiels dans la config
 * par exemple ajouter
 * [
 *  'latitude'  => 'latit',
 *  'longitude' => 'longit',
 * ],
 *
 */
class FieldsInfo
{
    public function __construct()
    {
    }

    static function filterLocations(): array
    {
        return [
            [
                'latitude'  => 'latitude',
                'longitude' => 'longitude',
            ],
            [
                'latitude'  => 'geoLatitude',
                'longitude' => 'geoLongitude',
            ],
        ];
    }
}
