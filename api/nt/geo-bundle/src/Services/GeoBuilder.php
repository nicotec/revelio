<?php

namespace Nicotec\GeoBundle\Services;

use Nicotec\GeoBundle\Manager\GeoManager;
use Nicotec\GeoBundle\Manager\Query;
use Nicotec\GeoBundle\Util\LocationStart;
use Nicotec\GeoBundle\Util\ModelAttribute;
use Symfony\Contracts\Translation\TranslatorInterface;

class GeoBuilder
{
    private $om;
    private $translator;
    private $dataGeocoder;
    private $ntGeoModelLocations;

    public function __construct(GeoManager $om, TranslatorInterface $translator, DataGeocoder $dataGeocoder, $ntGeoModelLocations)
    {
        $this->om = $om;
        $this->translator = $translator;
        $this->dataGeocoder = $dataGeocoder;
        $this->ntGeoModelLocations = $ntGeoModelLocations;
    }

    public function getOm(): GeoManager
    {
        return $this->om;
    }

    public function createNamedLocation(string $name): LocationStart
    {
        $ma = $this->initializeModelAttribute($name);

        $query = new Query($this->om, $ma);

        return new LocationStart($this->dataGeocoder, $this->om, $this->translator, $ma, $query);
    }

    public function createQuery(string $name): Query
    {
        $ma = $this->initializeModelAttribute($name);

        return new Query($this->om, $ma);
    }

    private function initializeModelAttribute(string $name): ModelAttribute
    {
        $modelLocation = $this->ntGeoModelLocations[$name];
        $attributes = $modelLocation['attributes'];

        $ma = new ModelAttribute();
        $ma->setModelName($modelLocation[ModelAttribute::ATTR_CLASS]);
        $ma->setAddress($attributes[ModelAttribute::ATTR_ADDRESS]);
        $ma->setZipCode($attributes[ModelAttribute::ATTR_ZIP_CODE]);
        $ma->setLocality($attributes[ModelAttribute::ATTR_LOCALITY]);
        $ma->setCountryCode($attributes[ModelAttribute::ATTR_COUNTRY_CODE]);
        $ma->setUpdated($attributes[ModelAttribute::ATTR_UPDATED]);

        $this->om->deleteLifecycleCallbacks($ma->getModelName());

        return $ma;
    }
}