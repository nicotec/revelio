<?php

namespace Nicotec\GeoBundle\Util;

class ModelAttribute
{
    const ATTR_CLASS = 'class';
    const ATTR_ADDRESS = 'address';
    const ATTR_ZIP_CODE = 'zipCode';
    const ATTR_LOCALITY = 'locality';
    const ATTR_UPDATED = 'updated';
    const ATTR_COUNTRY_CODE = 'countryCode';

    private $modelName;
    private $attrs = [];

    public function setModelName($modelName)
    {
        $this->modelName = $modelName;

        return $this;
    }

    public function getModelName()
    {
        return $this->modelName;
    }

    public function setAddress($elements)
    {
        $this->addElement(self::ATTR_ADDRESS, $elements);

        return $this;
    }

    public function getAddress()
    {
        return $this->getAttrName(self::ATTR_ADDRESS);
    }

    public function setZipCode($elements)
    {
        $this->addElement(self::ATTR_ZIP_CODE, $elements);

        return $this;
    }

    public function getZipCode()
    {
        return $this->getAttrName(self::ATTR_ZIP_CODE);
    }

    public function setLocality($elements)
    {
        $this->addElement(self::ATTR_LOCALITY, $elements);

        return $this;
    }

    public function getLocality()
    {
        return $this->getAttrName(self::ATTR_LOCALITY);
    }

    /**
     * @todo ???? $this->addElement ne contient que 2 options ci-dessous
     *
     * @param $countryCode
     * @param bool $type
     * @param array $options
     * @return $this
     */
    public function setCountryCode($countryCode, $type = false, $options = [])
    {
        $this->addElement(self::ATTR_COUNTRY_CODE, $countryCode, $type, $options);

        return $this;
    }

    public function getCountryCode()
    {
        return $this->getAttrName(self::ATTR_COUNTRY_CODE);
    }

    public function setUpdated($elements)
    {
        $this->addElement(self::ATTR_UPDATED, $elements);

        return $this;
    }

    public function getUpdated()
    {
        return $this->getAttrName(self::ATTR_UPDATED);
    }

    private function addElement($name, $elements)
    {
        $this->attrs[$name] = $elements;
    }

    public function getAttr($name)
    {
        return $this->attrs[$name];
    }

    public function getAttrName($name)
    {
        return $this->attrs[$name]['name'];
    }
}