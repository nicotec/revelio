<?php

namespace Nicotec\EmailingBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\EmailingBundle\Repository\ModelFragmentRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntemModelFragment')]
#[ORM\Table(name: 'ntem_model_fragment')]
#[ORM\Entity(repositoryClass: ModelFragmentRepository::class)]
class ModelFragment
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $html = null;

    #[ORM\ManyToOne(targetEntity: 'ModelFragmentType', inversedBy: 'modelFragments')]
    protected ModelFragmentType $modelFragmentType;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getHtml(): ?string
    {
        return $this->html;
    }

    public function setHtml(?string $html): self
    {
        $this->html = $html;

        return $this;
    }

    public function getModelFragmentType(): ?ModelFragmentType
    {
        return $this->modelFragmentType;
    }

    public function setModelFragmentType(?ModelFragmentType $modelFragmentType): self
    {
        $this->modelFragmentType = $modelFragmentType;

        return $this;
    }
}
