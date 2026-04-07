<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Nicotec\CrmBundle\Entity\Method as MT;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ApiResource(shortName: 'ntshCivilityLang')]
#[ORM\Table(name: 'ntsh_civility_lang')]
#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class CivilityLang
{
    const TO_STRING_FIELD = 'name';

    use MT\Uuid;

    #[ORM\Column(type: Types::STRING, nullable: false)]
    protected string $name;

    #[ORM\ManyToOne(targetEntity: 'Civility')]
    protected Civility $civility;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getCivility(): ?Civility
    {
        return $this->civility;
    }

    public function setCivility(?Civility $civility): self
    {
        $this->civility = $civility;

        return $this;
    }
}
