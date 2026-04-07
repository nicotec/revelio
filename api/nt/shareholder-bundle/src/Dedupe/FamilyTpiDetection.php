<?php

namespace Nicotec\ShareholderBundle\Dedupe;

class FamilyTpiDetection extends AbstractFamilyDetection
{
    const MODEL = 'tpi';
    const QUERY = 'tpi.query.nofoyer';
    const PROFILE = 'tpi.profile.foyer';
    const TEMPLATE = 'foyer';
    const ATTRIBUT_FIRST_NAME = 'nom';
    const ATTRIBUT_ADDRESS = 'adresse3';
    const ATTRIBUT_ZIPCODE = 'codePostal';
}
