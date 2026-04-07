<?php

namespace Nicotec\DedupeBundle\Adapter;

use Nicotec\DedupeBundle\Manager\DedupeManager;

abstract class AbstractDedupeAdapter implements DedupeAdapterInterface
{
    private $om;

    public function __construct(DedupeManager $om)
    {
        $this->om = $om;
    }

    /**
     * @return DedupeManager
     */
    public function getObjectManager()
    {
        return $this->om;
    }
}