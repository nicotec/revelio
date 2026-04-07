<?php

namespace Nicotec\ShareholderBundle\Dedupe;

class FamilyTpiArchiveDetection extends AbstractFamilyDetection
{
    const MODEL = 'tpiarchive';
    const QUERY = 'tpi.query.nofoyer';
    const PROFILE = 'tpi.profile.foyer';
    const TEMPLATE = 'foyer';
    const ATTRIBUT_FIRST_NAME = 'nom';
    const ATTRIBUT_ADDRESS = 'adresse3';
    const ATTRIBUT_ZIPCODE = 'codePostal';
}
