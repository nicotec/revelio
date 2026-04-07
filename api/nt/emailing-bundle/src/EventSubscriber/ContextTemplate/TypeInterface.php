<?php

namespace Nicotec\EmailingBundle\EventSubscriber\ContextTemplate;

interface TypeInterface
{
    public function getTypeName(): ?string;

    public function getTypeDescription(): ?string;
}
