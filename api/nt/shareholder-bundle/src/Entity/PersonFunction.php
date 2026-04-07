<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;

#[ApiResource(
    shortName: 'ntshFunctionPerson',
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ORM\Table(name: 'ntsh_function_person')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class PersonFunction
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;

    #[ORM\Column(type: Types::STRING)]
    protected ?string $name = null;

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
