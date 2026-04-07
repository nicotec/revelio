<?php

namespace Nicotec\EventBundle\Entity\Custom;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use DateTimeInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'nteventEventCalendar',
    paginationEnabled: false,
)]
final class EventCalendar
{
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public string $id;

    public array $titles = [];

    public ?string $urlImage = null;

    public ?DateTimeInterface $start;

    public ?DateTimeInterface $end;

    /** @deprecated */
    public bool $isOnline; //@todo doublon avec Event::$isOnline

    public bool $isInscriptionOpen;

    public bool $isInscriptionAvailable;

    public bool $isEnd;

    public int $nbRemainingPlaces;

    public int $percentOccupancy;

    public ?string $linkInscription = null;

    public int $nbInscription;

    public int $nbPerson;

//    public bool $nbSpaceAvailable;

    public bool $isLastPlaces;

    public ?string $className = null;

    public ?string $style = null;

    public array $persons = [];
}
