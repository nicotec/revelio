<?php

namespace Nicotec\GeoBundle\Filter;

use Nicotec\GeoBundle\Filter\Country\CountryFilterInterface;

class StandardPostal
{
    public static function transformLocality(?string $countryCode, ?string $text, ?string $type = 'latin'): ?string
    {
        $text = preg_replace("/[0-9]/", "", $text);
        $text = strtoupper(trim($text));
        $text = self::separator($text);

        if ($type === 'latin') {
            $text = self::$type($text);
        }

        /** @var CountryFilterInterface $filter */
        $filter = self::getFilter($countryCode);
        $text = $filter::locality($text);

        //last
        $text = str_replace(' ', '', $text);

        return $text;
    }

    public static function transformPostalCode(?string $text, ?string $type = 'latin'): ?string
    {
        $text = strtoupper(trim($text));
        $text = self::separator($text);

        if ($type) {
            $text = self::$type($text);
        }

        //last
        $text = str_replace(' ', '', $text);

        return $text;
    }

    public static function isDistrict(?string $countryCode, ?string $locality): ?string
    {
        /** @var CountryFilterInterface $filter */
        $filter = self::getFilter($countryCode);

        return $filter::isDistrict($locality);
    }

    private static function getFilter(?string $countryCode): string
    {
        $prefix = __NAMESPACE__ . '\Country';

        if ($countryCode) {
            $countryCode = strtoupper(trim($countryCode));

            $classFilter = $prefix . '\\' . $countryCode . 'Filter';
            if (class_exists($classFilter)) {
                return $classFilter;
            }
        }

        return $prefix . '\DefaultFilter';
    }

    protected static function separator(?string $text): ?string
    {
        $l = str_replace(
            ['\'', '-', '_'],
            [' ', ' ', ' '], $text);

        return $l;
    }

    protected static function latin(?string $locality): ?string
    {
        $l = str_replace(
            ['à', 'â', 'ä', 'á', 'ã', 'å',
                'î', 'ï', 'ì', 'í',
                'ô', 'ö', 'ò', 'ó', 'õ', 'ø',
                'ù', 'û', 'ü', 'ú',
                'é', 'è', 'ê', 'ë',
                'ç', 'ÿ', 'ñ',
                'À', 'Â', 'Ä', 'Á', 'Ã', 'Å',
                'Î', 'Ï', 'Ì', 'Í',
                'Ô', 'Ö', 'Ò', 'Ó', 'Õ', 'Ø',
                'Ù', 'Û', 'Ü', 'Ú',
                'É', 'È', 'Ê', 'Ë',
                'Ç', 'Ÿ', 'Ñ',],
            ['a', 'a', 'a', 'a', 'a', 'a',
                'i', 'i', 'i', 'i',
                'o', 'o', 'o', 'o', 'o', 'o',
                'u', 'u', 'u', 'u',
                'e', 'e', 'e', 'e',
                'c', 'y', 'n',
                'A', 'A', 'A', 'A', 'A', 'A',
                'I', 'I', 'I', 'I',
                'O', 'O', 'O', 'O', 'O', 'O',
                'U', 'U', 'U', 'U',
                'E', 'E', 'E', 'E',
                'C', 'Y', 'N',], $locality);

        return strtoupper($l);
    }
}