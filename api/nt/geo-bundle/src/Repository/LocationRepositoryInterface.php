<?php

namespace Nicotec\GeoBundle\Repository;

interface LocationRepositoryInterface
{
    public function iniBddImportLocation(string $modelName): bool;

    /**
     * Search line without location
     */
    public function findAllToUpdateLocation(string $modelName, string $attributeUpdated): ?array;

    /**
     * Reset the errors locations
     * @deprecated car gérer directement avec le similar_text sur l'adresse
     */
    public function resetErrorLocation(string $modelName): ?array;

    /**
     * Account the rest of location
     */
    public function countWaiting(string $modelName, string $attributeUpdated): int;
}