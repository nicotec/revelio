<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Repository\FormConfRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntcrmFormConf')]
#[ORM\Table(name: 'ntcrm_form_conf')]
#[ORM\Entity(repositoryClass: FormConfRepository::class)]
class FormConf
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\OneToMany(mappedBy: 'formConf', targetEntity: FormFieldNestedTree::class, orphanRemoval: true)]
    private Collection $formFieldNestedTrees;

    #[ORM\OneToMany(mappedBy: 'formConf', targetEntity: SearchMemory::class, orphanRemoval: true)]
    private Collection $searchMemories;

    public function __construct()
    {
        $this->formFieldNestedTrees = new ArrayCollection();
        $this->searchMemories = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getFormFieldNestedTrees(): ArrayCollection|Collection
    {
        return $this->formFieldNestedTrees;
    }

    public function setFormFieldNestedTrees(ArrayCollection|Collection $formFieldNestedTrees): FormConf
    {
        $this->formFieldNestedTrees = $formFieldNestedTrees;

        return $this;
    }

    public function getSearchMemories(): ArrayCollection|Collection
    {
        return $this->searchMemories;
    }

    public function setSearchMemories(ArrayCollection|Collection $searchMemories): FormConf
    {
        $this->searchMemories = $searchMemories;

        return $this;
    }
}
