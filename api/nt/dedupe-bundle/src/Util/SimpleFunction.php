<?php

namespace Nicotec\DedupeBundle\Util;

class SimpleFunction
{
    private string $trans;

    public function __construct(private $name, private $callable, array $options = [])
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCallable(): mixed
    {
        return $this->callable[0]->{$this->callable[1]}();
    }

    public function setTrans(string $trans): void
    {
        $this->trans = $trans;
    }

    public function getTrans(): string
    {
        return $this->trans;
    }
}
