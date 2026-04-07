<?php

namespace Nicotec\CrmBundle\Entity\State;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Nicotec\CrmBundle\State\LanguageProvider;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'ntcrmLanguage',
    operations: [
        new Get(),
        new GetCollection(),
    ],
    paginationEnabled: false,
    provider: LanguageProvider::class,
)]
class Language
{
    #[ApiProperty(identifier: true)]
    #[Assert\NotBlank]
    public string $id;

    public string $name;

    public string $iso;
}
