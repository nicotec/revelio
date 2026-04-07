<?php

namespace Nicotec\CrmBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class Column
{
    #[ApiProperty(identifier: true)]
    #[Groups(['column:read'])]
    #[Assert\NotBlank]
    public ?string $field;

    #[Groups(['column:read'])]
    public ?string $type = null;

    #[Groups(['column:read'])]
    public ?string $align = 'left';

    #[Groups(['column:read'])]
    public ?string $cellClassName = null;

    #[Groups(['column:read'])]
    public ?string $classes = null;

    #[Groups(['column:read'])]
    public ?bool $disableReorder = false;

    #[Groups(['column:read'])]
    public ?string $headerAlign = null;

    #[Groups(['column:read'])]
    public ?string $headerClassName = null;

    #[Groups(['column:read'])]
    public ?string $headerName = null;

    #[Groups(['column:read'])]
    public ?bool $hide = false;

    #[Groups(['column:read'])]
    public ?bool $hideable = true;

    #[Groups(['column:read'])]
    public ?string $minWidth = null;

    #[Groups(['column:read'])]
    public ?string $renderCell = null;

    #[Groups(['column:read'])]
    public ?bool $resizable = true;

    #[Groups(['column:read'])]
    public ?bool $sortable = false;

    #[Groups(['column:read'])]
    public ?string $style = null;

    #[Groups(['column:read'])]
    public ?string $width = null;

    #[Groups(['column:read'])]
    public ?string $targetEntityUrl = null;

    #[Groups(['column:read'])]
    public ?string $toStringField = null;

    #[Groups(['column:read'])]
    public array $associationMappings = [];
}
