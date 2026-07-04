<?php

namespace App\Operation;

use ApiPlatform\Metadata\Operation\PathSegmentNameGeneratorInterface;
use Doctrine\Inflector\InflectorFactory;

class ApiPathSegmentNameGenerator implements PathSegmentNameGeneratorInterface
{
    private object $inflectorFactory;

    public function __construct(private ?string $prefixApi)
    {
        $this->inflectorFactory = InflectorFactory::create()->build();
    }

    public function getSegmentName(string $name, bool $collection = true): string
    {
        if (str_starts_with($this->prefixApi, '/')) {
            $this->prefixApi = substr($this->prefixApi, 1);
        }

        if (!str_ends_with($this->prefixApi, '/')) {
            $this->prefixApi = $this->prefixApi . '/';
        }

        return $collection ? $this->dashize($this->inflectorFactory->pluralize($this->prefixApi . $name))
            : $this->dashize($this->prefixApi . $name);
    }

    private function dashize(string $string): string
    {
        return strtolower(preg_replace('~(?<=\\w)([A-Z])~', '-$1', $string));
    }

}
