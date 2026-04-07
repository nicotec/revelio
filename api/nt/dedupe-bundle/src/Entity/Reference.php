<?php

namespace Nicotec\DedupeBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Nicotec\DedupeBundle\Repository\ReferenceRepository;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntdeReference')]
#[ORM\Table(name: 'ntde_reference')]
#[ORM\Entity(repositoryClass: ReferenceRepository::class)]
class Reference
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $prefixTerm = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $term = null;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    private ?string $idModel = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getPrefixTerm(): ?string
    {
        return $this->prefixTerm;
    }

    public function setPrefixTerm(?string $prefixTerm): self
    {
        $this->prefixTerm = $prefixTerm;

        return $this;
    }

    public function getTerm(): ?string
    {
        return $this->term;
    }

    public function setTerm(?string $term): self
    {
        $this->term = $term;

        return $this;
    }

    public function getIdModel(): ?string
    {
        return $this->idModel;
    }

    public function setIdModel(?string $idModel): self
    {
        $this->idModel = $idModel;

        return $this;
    }
}
