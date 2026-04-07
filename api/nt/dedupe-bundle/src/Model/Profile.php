<?php

namespace Nicotec\DedupeBundle\Model;

use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;

abstract class Profile
{
    protected string $id;
    protected ArrayCollection $fusions;
    protected string $slug;
    protected string $name;
    protected string $modelName;
    protected string $queryName;
    protected array $firstAttributes;
    protected array $lastAttributes;
    protected int $percentSimilar = 0;
    protected int $percentResultAuthorize = 0;
    protected int|float $timeReference;
    protected int|float $timeSimilarity;
    protected int|float $timeResult;
    protected int $memoryUsage;
    protected array $dataConfig;
    protected int $statPercentIndex = 0;
    protected int $statPercentDetect = 0;
    protected int $statPercentPostDetect = 0;
    protected int $statPercentFusion = 0;
    protected DateTimeInterface $created;
    protected DateTimeInterface $updated;

    public function __construct()
    {
        $this->fusions = new ArrayCollection();
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @deprecated ?????
     */
    public function getFusions(): ArrayCollection
    {
        return $this->fusions;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @todo Donner un nom à la requête enregistrée
     */
    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getModelName(): string
    {
        return $this->modelName;
    }

    public function setModelName($modelName): self
    {
        $this->modelName = $modelName;

        return $this;
    }

    public function getQueryName(): string
    {
        return $this->queryName;
    }

    public function setQueryName($queryName): self
    {
        $this->queryName = $queryName;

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

    public function getTimeReference(): int|float
    {
        return $this->timeReference;
    }

    public function setTimeReference(int|float $timeReference): self
    {
        $this->timeReference = $timeReference;

        return $this;
    }

    public function getTimeSimilarity(): int|float
    {
        return $this->timeSimilarity;
    }

    public function setTimeSimilarity(int|float $timeSimilarity): self
    {
        $this->timeSimilarity = $timeSimilarity;

        return $this;
    }

    public function getTimeResult(): int|float
    {
        return $this->timeResult;
    }

    public function setTimeResult(int|float $timeResult): self
    {
        $this->timeResult = $timeResult;

        return $this;
    }

    public function getMemoryUsage(): int
    {
        return $this->memoryUsage;
    }

    public function setMemoryUsage(int $memoryUsage): self
    {
        $this->memoryUsage = $memoryUsage;

        return $this;
    }

    /**
     * @todo getDataConfig ?string-> setDataConfig array => faire un getter array et json séparé
     */
    public function getDataConfig(): ?string
    {
        if ($this->dataConfig) {
            return unserialize($this->dataConfig);
        }

        return null;
    }

    public function setDataConfig(array $dataConfig): self
    {
        $this->dataConfig = serialize($dataConfig);

        return $this;
    }

    public function getStatPercentIndex(): int
    {
        return $this->statPercentIndex;
    }

    public function setStatPercentIndex(int $statPercentIndex): self
    {
        $this->statPercentIndex = $statPercentIndex;

        return $this;
    }

    public function getStatPercentDetect(): int
    {
        return $this->statPercentDetect;
    }

    public function setStatPercentDetect(int $statPercentDetect): self
    {
        $this->statPercentDetect = $statPercentDetect;

        return $this;
    }

    public function getStatPercentPostDetect(): int
    {
        return $this->statPercentPostDetect;
    }

    public function setStatPercentPostDetect(int $statPercentPostDetect): self
    {
        $this->statPercentPostDetect = $statPercentPostDetect;

        return $this;
    }

    public function getStatPercentFusion(): int
    {
        return $this->statPercentFusion;
    }

    public function setStatPercentFusion(int $statPercentFusion): self
    {
        $this->statPercentFusion = $statPercentFusion;

        return $this;
    }

    public function getCreated(): DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(DateTimeInterface $created)
    {
        $this->created = $created;
    }

    public function getUpdated(): DateTimeInterface
    {
        return $this->updated;
    }

    public function setUpdated(DateTimeInterface $updated): self
    {
        $this->updated = $updated;

        return $this;
    }
}
