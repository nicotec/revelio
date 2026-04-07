<?php

namespace Nicotec\ShareholderBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;

class EntityCountProvider implements ProviderInterface
{
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object
    {
        return new BlogPost($uriVariables['id']);
    }
}
