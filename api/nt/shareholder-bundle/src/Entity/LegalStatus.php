<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Nicotec\CrmBundle\Entity\Method as MT;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource(shortName: 'ntshLegalStatus')]
#[ORM\Table(name: 'ntsh_legal_status')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class LegalStatus
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;
}
