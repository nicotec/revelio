<?php

namespace Nicotec\EmailingBundle\Entity\Custom;

use ApiPlatform\Symfony\Action\NotFoundAction;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use DateTimeInterface;
use Ramsey\Uuid\Lazy\LazyUuidFromString;

#[ApiResource(
    shortName: 'ntemCampaignCreate',
    operations: [
        new Get(status: 404, controller: NotFoundAction::class, read: false),
        new GetCollection(status: 404, controller: NotFoundAction::class, read: false),
        new Post(output: CampaignCreate::class, messenger: true)
    ],
    paginationEnabled: false,
)]
class CampaignCreate
{
    #[ApiProperty(identifier: true)]
    public string $id = '-';

    public string|null $searchMemory = null;

    public LazyUuidFromString|string|null $modelNewsletter = null;

    public DateTimeInterface|null $dateSubmit = null;

    public LazyUuidFromString|string|null $campaignId = null;

    public string|null $error = null;
}
