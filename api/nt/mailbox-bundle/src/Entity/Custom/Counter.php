<?php

namespace Nicotec\MailboxBundle\Entity\Custom;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Nicotec\MailboxBundle\State\CounterProvider;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'ntmbCounter',
    paginationEnabled: false,
)]
#[Get(provider: CounterProvider::class)]
final class Counter
{
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public string $id;

    public int $notRead = 0;

    public int $inbox = 0;

    public int $important = 0;

    public int $favorite = 0;

    public int $sent = 0;

    public int $snoozed = 0;

    public int $archive = 0;

    public int $draft = 0;

    public int $trash = 0;

    public int $spam = 0;

    public Collection|array $counterLabels;

    public function __construct()
    {
        $this->counterLabels = new ArrayCollection();
    }

    /**
     * @return Collection|CounterLabel[]
     */
    public function getCounterLabels(): Collection|array
    {
        return $this->counterLabels;
    }
}
