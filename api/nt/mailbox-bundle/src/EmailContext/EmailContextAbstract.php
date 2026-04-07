<?php

namespace Nicotec\MailboxBundle\EmailContext;

/**
 * @deprecated
 * Class EmailContextAbstract
 * @package Nicotec\MailboxBundle\EmailContext
 */
abstract class EmailContextAbstract implements EmailContextInterface
{
    private $parameters = [];

    public function all(): array
    {
        return $this->parameters;
    }

    public function add(string $key, $parameter): void
    {
        $this->parameters[$key] = $parameter;
    }

    public function adds(array $parameters): void
    {
        $this->parameters = array_merge($this->parameters, $parameters);
    }

    public function remove(string $key): void
    {
        unset($this->parameters[$key]);
    }

    public function reset(): void
    {
        $this->parameters = [];
    }
}
