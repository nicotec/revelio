<?php

namespace Nicotec\CrmBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use Nicotec\CrmBundle\State\ColumnAllProvider;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[Get(
    shortName: 'ntcrmColumnAll',
    normalizationContext: [
        'skip_null_values' => true,
        'groups' => ['column:read']
    ],
    provider: ColumnAllProvider::class
)]
class ColumnAll
{
    #[ApiProperty(identifier: true)]
    #[Groups(['column:read'])]
    #[Assert\NotBlank]
    public ?string $id = null;

    #[Groups(['column:read'])]
    #[Assert\NotBlank]
    public ?string $name = null;

//    #[Groups(['column:read'])]
    #[Assert\NotBlank]
    public ?string $namespace = null;

    #[Groups(['column:read'])]
    #[Assert\NotBlank]
    public ?string $route = null;

    #[Groups(['column:read'])]
    public ?int $isImport = 0;

    #[Groups(['column:read'])]
    public ?int $isExport = 0;

    #[Groups(['column:read'])]
    public ?int $isSearchSimple = 0;

    #[Groups(['column:read'])]
    public ?array $paginationList = [10, 15, 20, 25, 30, 50, 100];

    #[Groups(['column:read'])]
    public ?string $defaultSortedDataField = null;

    #[Groups(['column:read'])]
    public ?string $defaultSortedOrder = 'asc';

    #[Groups(['column:read'])]
    public ?array $columns = null;
}
