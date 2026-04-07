<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Nicotec\CrmBundle\Entity\Method as MT;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource(shortName: 'ntshCivilityGroup')]
#[ORM\Table(name: 'ntsh_civility_group')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class CivilityGroup
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;

    #[ORM\Column(type: Types::STRING, nullable: false)]
    private string $name;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }
}
