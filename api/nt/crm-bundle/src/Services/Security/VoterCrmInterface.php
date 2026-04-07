<?php

namespace Nicotec\CrmBundle\Services\Security;

use Nicotec\CrmBundle\Util\AutoconfigureTagCrmEnum;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag(AutoconfigureTagCrmEnum::Voter->value)]
interface VoterCrmInterface
{
    public function getFamily(): string;

    public function getCategory(): string;

    public function getSupportsList(): array|string;

    public function getNameVoterList(): ?string;
}
