<?php

namespace Nicotec\DedupeBundle\Mapper;

class ProfileConfig
{
    private string $slug;
    private string $name;
    private array $firstAttributes;
    private int $percentSimilar;
    private array $lastAttributes;
    private int $percentResultAuthorize;

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getFirstAttributes(): array
    {
        return $this->firstAttributes;
    }

    public function setFirstAttributes(array $firstAttributes): self
    {
        $this->firstAttributes = $firstAttributes;

        return $this;
    }

    public function getPercentSimilar(): int
    {
        return $this->percentSimilar;
    }

    public function setPercentSimilar(int $percentSimilar): self
    {
        $this->percentSimilar = $percentSimilar;

        return $this;
    }

    public function getLastAttributes(): array
    {
        return $this->lastAttributes;
    }

    public function setLastAttributes(array $lastAttributes): self
    {
        $this->lastAttributes = $lastAttributes;

        return $this;
    }

    public function getPercentResultAuthorize(): int
    {
        return $this->percentResultAuthorize;
    }

    public function setPercentResultAuthorize(int $percentResultAuthorize): self
    {
        $this->percentResultAuthorize = $percentResultAuthorize;

        return $this;
    }
}
