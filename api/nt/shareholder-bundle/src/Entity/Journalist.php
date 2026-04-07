<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;
use Nicotec\ShareholderBundle\Entity\Group\PersonGroup;

#[ApiResource(
    shortName: 'ntshJournalist',
//    normalizationContext: ['jsonld_embed_context' => true],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(PropertyFilter::class)]
#[ORM\Table(name: 'ntsh_journalist')]
#[ORM\Entity]
#[ORM\Index(fields: ['id'])]
#[ORM\Index(fields: ['idOld'])]
#[ORM\Index(fields: ['firstname'])]
#[ORM\Index(fields: ['lastname'])]
#[ORM\Index(fields: ['email'])]
#[ORM\Index(fields: ['addressStreet'])]
#[ORM\Index(fields: ['addressPlace'])]
#[ORM\Index(fields: ['addressFloorDoor'])]
#[ORM\Index(fields: ['addressBuilding'])]
#[ORM\Index(fields: ['addressCity'])]
#[ORM\Index(fields: ['addressZipcode'])]
#[ORM\Index(fields: ['comment'])]
#[ORM\HasLifecycleCallbacks]
class Journalist
{
    use MT\Uuid;
    use PersonGroup;
    use MT\SocialNetworkLink\SocialNetworkLink;
    use MT\CreatedUpdated;
}
