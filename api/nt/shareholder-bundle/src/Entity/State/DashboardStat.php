<?php

use ApiPlatform\Metadata\ApiProperty;

/** @deprecated ??? */
class DashboardStat
{
    #[ApiProperty(identifier: true)]
    public ?string $id;

    public ?string $type = null;
}
