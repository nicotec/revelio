<?php

namespace Nicotec\DedupeBundle\Component\Controller;

use Symfony\Component\HttpFoundation\Request;

interface DedupeControllerInterface
{
    public function calculation(Request $request);

    public function result(Request $request, string $profileId);

    public function movementAll(Request $request, string $profileId, string $type);

    public function movement(Request $request, string $profileId);

    public function movementReset(Request $request, string $profileId);

    public function profileReset(Request $request, string $profileId);
}
