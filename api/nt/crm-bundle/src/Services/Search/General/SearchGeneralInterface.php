<?php

namespace Nicotec\CrmBundle\Services\Search\General;

use Nicotec\CrmBundle\Util\AutoconfigureTagCrmEnum;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag(AutoconfigureTagCrmEnum::SearchGeneral->value)]
interface SearchGeneralInterface
{
    public function execute(): self;
}
