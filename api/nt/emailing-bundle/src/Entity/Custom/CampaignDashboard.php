<?php

namespace Nicotec\EmailingBundle\Entity\Custom;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use DateTimeInterface;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @deprecated ?????? => state
 */
#[ApiResource(
    shortName: 'ntemCampaignDashboard',
    paginationEnabled: false,
)]
final class CampaignDashboard
{
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public string $id;

    public array $titles = [];

    public ?DateTimeInterface $dateSubmit;

    public array $statistics = [];
}
