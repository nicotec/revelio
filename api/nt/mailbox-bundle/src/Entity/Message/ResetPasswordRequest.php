<?php

namespace Nicotec\MailboxBundle\Entity\Message;

use ApiPlatform\Metadata\ApiResource;
use Symfony\Component\Validator\Constraints as Assert;

//#[ApiResource(
//    collectionOperations: ['post' => ['status' => 202]],
//    itemOperations: [],
//    shortName: 'ntmbResetPasswordRequest',
//    messenger: true,
//    output: false,
//)]
final class ResetPasswordRequest
{
    #[Assert\NotBlank]
    public string $username;
}
