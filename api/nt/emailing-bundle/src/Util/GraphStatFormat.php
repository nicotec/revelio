<?php

namespace Nicotec\EmailingBundle\Util;

class GraphStatFormat
{
    public function __construct(private string $unit, private array $dates, private array $data,private bool $isOneResult = false)
    {
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function getDates(): array
    {
        return $this->dates;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function toArray(): array
    {
        if (!$this->isOneResult) {
            return [
                'unit' => $this->unit,
                'dates' => $this->dates,
                'data' => $this->data,
            ];
        }

        return $this->data;
    }
}
