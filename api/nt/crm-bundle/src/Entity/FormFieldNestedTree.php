<?php

namespace Nicotec\CrmBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Nicotec\CrmBundle\Repository\FormFieldNestedTreeRepository;
use Ramsey\Uuid\Doctrine\UuidGenerator;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(shortName: 'ntcrmFormFieldNestedTree')]
#[ORM\Table(name: 'ntcrm_form_field_nested_tree')]
#[ORM\Entity(repositoryClass: FormFieldNestedTreeRepository::class)]
class FormFieldNestedTree
{
    #[ORM\Id, ORM\Column(type: 'uuid', unique: true), ORM\GeneratedValue(strategy: 'CUSTOM'), ORM\CustomIdGenerator(class: UuidGenerator::class)]
    protected LazyUuidFromString|string|null $id = null;

    #[ORM\Column(name: 'file', type: Types::STRING, nullable: true)]
    protected ?string $file = null;

    #[ORM\Column(name: 'type', type: Types::INTEGER, nullable: true)]
    protected ?int $type = null;

    #[ORM\Column(name: 'title', type: Types::STRING, length: 64, nullable: true)]
    //#[Gedmo\Sluggable]
    #[Gedmo\Translatable]
    private ?string $title = null;

    #[Gedmo\TreeLeft]
    #[ORM\Column(name: 'lft', type: Types::INTEGER, nullable: true)]
    private ?int $lft = null;

    #[Gedmo\TreeRight]
    #[ORM\Column(name: 'rgt', type: Types::INTEGER, nullable: true)]
    private ?int $rgt = null;

    #[Gedmo\TreeLevel]
    #[ORM\Column(name: 'lvl', type: Types::INTEGER, nullable: true)]
    private ?int $lvl = null;

    #[Gedmo\TreeRoot]
    #[ORM\ManyToOne(targetEntity: FormFieldNestedTree::class)]
    #[ORM\JoinColumn(name: 'tree_root', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?FormFieldNestedTree $root = null;

    #[Gedmo\TreeParent]
    #[ORM\ManyToOne(targetEntity: FormFieldNestedTree::class, inversedBy: 'children')]
    #[ORM\JoinColumn(name: 'parent_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private ?FormFieldNestedTree $parent = null;

    #[ORM\OneToMany(mappedBy: 'parent', targetEntity: FormFieldNestedTree::class)]
    private Collection $children;

    #[ORM\Column(name: 'slug', type: Types::STRING, length: 128, nullable: true)]
    #[Gedmo\Translatable]
    #[Gedmo\Slug]
    private ?string $slug;

    #[ORM\ManyToOne(targetEntity: FormConf::class, inversedBy: 'formFieldNestedTrees')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?FormConf $formConf = null;

    public function __construct()
    {
        $this->children = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getFile(): ?string
    {
        return $this->file;
    }

    public function setFile(?string $file): FormFieldNestedTree
    {
        $this->file = $file;

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(?int $type): FormFieldNestedTree
    {
        $this->type = $type;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): FormFieldNestedTree
    {
        $this->title = $title;

        return $this;
    }

    public function getRoot(): ?FormFieldNestedTree
    {
        return $this->root;
    }

    public function setRoot(?FormFieldNestedTree $root): FormFieldNestedTree
    {
        $this->root = $root;

        return $this;
    }

    public function getParent(): ?FormFieldNestedTree
    {
        return $this->parent;
    }

    public function setParent(?FormFieldNestedTree $parent): FormFieldNestedTree
    {
        $this->parent = $parent;

        return $this;
    }

    public function getChildren(): ArrayCollection
    {
        return $this->children;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): FormFieldNestedTree
    {
        $this->slug = $slug;

        return $this;
    }

    public function getFormConf(): ?FormConf
    {
        return $this->formConf;
    }

    public function setFormConf(?FormConf $formConf): FormFieldNestedTree
    {
        $this->formConf = $formConf;

        return $this;
    }
}
