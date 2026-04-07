<?php

namespace Nicotec\DedupeBundle\Model;

use Nicotec\DedupeBundle\Entity\Profile;

interface FusionRepositoryInterface
{
    /*
     * Affiche uniquement les résultats qui n'ont pas été classés "à traités" ou "à ne pas traités"
     */
    public function byIsNoValid(Profile $profile, $percentMin): ?array;

    /*
     * Affiche uniquement les résultats ont été classés "à traités" ou "à ne pas traités"
     */
    public function byIsValid(Profile $profile): ?array;

    public function countNoDealings(Profile $profile): int;

    /*
     * Affiche la somme des classés "à traités"
     */
    public function countIsOk(Profile $profile): int;

    /*
     * Affiche la somme des classés "à ne pas traités"
     */
    public function countIsNotOk(Profile $profile): int;

    public function countResults(Profile $profile, $percentMin): int;

    public function countTotal(Profile $profile, $percentMin = 0): int;

    public function updateResetType(Profile $profileModel): void;

    /*
     * Update uniquement les résultats à "à traités" ou "à ne pas traités"
     */
    public function updateValidType(Profile $profile, $type, $results, $isLockOff = false): void;

}