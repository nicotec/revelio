<?php

namespace Nicotec\ShareholderBundle\Dedupe;

class FamilyActionnaireDetection extends AbstractFamilyDetection
{
    const MODEL = 'actionnaire';
    const QUERY = 'actionnaire.query.nofoyer'; //test / all
    const PROFILE = 'actionnaire.profile.foyer';
    const TEMPLATE = 'foyer';
    const ATTRIBUT_FIRST_NAME = 'nom';
    const ATTRIBUT_ADDRESS = 'adresse3';
    const ATTRIBUT_ZIPCODE = 'codePostal';
}
