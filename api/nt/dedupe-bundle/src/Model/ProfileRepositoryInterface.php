<?php

namespace Nicotec\DedupeBundle\Model;

interface ProfileRepositoryInterface
{
    public function removeProfileObsoletes(): void;
}