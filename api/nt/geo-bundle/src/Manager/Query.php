<?php

namespace Nicotec\GeoBundle\Manager;

use Nicotec\GeoBundle\Entity\Location;
use Nicotec\GeoBundle\Util\ModelAttribute;

class Query
{
    private $om;
    private $ma;

    public function __construct(GeoManager $om, ModelAttribute $ma)
    {
        $this->om = $om;
        $this->ma = $ma;
    }

    /**
     * Mise à niveau si importation d'une nouvelle base de données qui possède déjà des informations de géolocalisation
     */
    public function iniBddImportLocation()
    {
        return $this->om->getRepository(Location::class)->iniBddImportLocation($this->ma->getModelName());
    }

    public function getArrayResultToUpdateLocation(): array
    {
        return $this->om->getRepository(Location::class)->findAllToUpdateLocation($this->ma->getModelName(), $this->ma->getAttrName(ModelAttribute::ATTR_UPDATED));
    }

    public function resetErrorLocation()
    {
        return $this->om->getRepository(Location::class)->resetErrorLocation($this->ma->getModelName());
    }

    public function countWaiting(): int
    {
        return $this->om->getRepository(Location::class)->countWaiting($this->ma->getModelName(), $this->ma->getAttrName(ModelAttribute::ATTR_UPDATED));
    }

    public function countWaitingAll(): int
    {
        //@todo: Implement countWaitingAll() method.
    }

    public function find($id): ?object
    {
        return $this->om->getRepository($this->ma->getModelName())->find($id);
    }
}
