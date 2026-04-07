<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;

#[ApiResource(
    shortName: 'ntshShareholderOrigin',
//    normalizationContext: ['jsonld_embed_context' => true],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ORM\Table(name: 'ntsh_shareholder_origin')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class ShareholderOrigin
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    protected string $name;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;

        return $this;
    }
}
