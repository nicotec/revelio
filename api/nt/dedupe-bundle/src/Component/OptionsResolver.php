<?php

namespace Nicotec\DedupeBundle\Component;

use Nicotec\DedupeBundle\Component\OptionsResolver\Exception\InvalidOptionsException;

class OptionsResolver
{
    private array $options = [];

    public function setDefaults(array $options): void
    {
        $this->options = $options;
    }

    public function add($key, $value): void
    {
        $this->options = array_merge($this->options, [$key => $value]);
    }

    /**
     * @deprecated
     * isValid n'est pas bool ????
     */
    public function isValid(): void
    {
        if (isset($this->options['class'])) {
            if (!class_exists($this->options['class'])) {
                throw new InvalidOptionsException('Class no exist: ' . $this->options['class']);
            }
        } else {
            throw new InvalidOptionsException('Option "class" required');
        }

        if (!isset($this->options['attribute_update'])) {
            throw new InvalidOptionsException('Option "attribute_update" required');
        }

        if (!isset($this->options['attribute_create'])) {
            throw new InvalidOptionsException('Option "attribute_create" required');
        }
    }

    public function getClass(): string
    {
        return $this->options['class'];
    }

    public function getDomain(): ?string
    {
        if (isset($this->options['translation_domain'])) {
            return $this->options['translation_domain'];
        }

        return null;
    }

    public function getAttributeUpdate(): ?string
    {
        return $this->options['attribute_update'];
    }

    public function getAttributeCreate(): ?string
    {
        return $this->options['attribute_create'];
    }

    public function getAttributeBasket(): ?string
    {
        if (isset($this->options['attribute_basket'])) {
            return $this->options['attribute_basket'];
        }

        return null;
    }
}
