<?php

namespace Nicotec\CrmBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use Nicotec\CrmBundle\State\SearchGeneralProvider;

#[ApiResource(
    shortName: 'ntcrmSearchGeneralState',
    description: 'General research aggregate',
    output: SearchGeneralState::class,
    paginationEnabled: false,
    provider: SearchGeneralProvider::class,
)]
#[Get(
//    normalizationContext: ['groups' => ['voterUser:read']],
    security: "is_granted('VOTER_USER_SEARCH_GENERAL', object)"
)]
class SearchGeneralState
{
    #[ApiProperty(identifier: true)]
    public string $id;

    public float $time = 0;

    public int $count = 0;

    public array $titles = [];

    public array $entities = [];

    public function addTime(float $time = 0): void
    {
        $this->time += $time;
    }

    public function addCount(int $count = 0): void
    {
        $this->count += $count;
    }

    public function addTitle(array $titles = []): void
    {
        $this->titles = array_merge($this->titles, $titles);
    }

    public function addEntity(array $entity = []): void
    {
        $this->entities = array_merge($this->entities, $entity);
    }
}
