<?php

namespace Nicotec\EmailingBundle\Security\Voter;

use Nicotec\CrmBundle\Services\Security\AbstractVoterCrm;
use Nicotec\EmailingBundle\Entity\ModelNewsletter;
use Nicotec\EmailingBundle\Entity\ModelNewsletterLang;
use Nicotec\EmailingBundle\Entity\ModelNewsletterLangAttachment;
use Nicotec\EmailingBundle\Entity\ModelNewsletterType;

class ModelNewsletterVoter extends AbstractVoterCrm
{
    public function getVotersName(): array
    {
        return [
            'MODEL_NEWSLETTER_CREATE',
            'MODEL_NEWSLETTER_READ',
            'MODEL_NEWSLETTER_EDIT',
            'MODEL_NEWSLETTER_DELETE',
        ];
    }

    public function getFamily(): string
    {
        return 'emailing';
    }

    public function getCategory(): string
    {
        return 'model_newsletter';
    }

    public function getNameVoterList(): string
    {
        return 'MODEL_NEWSLETTER_READ';
    }

    public function getSupportsList(): array
    {
        return [
            ModelNewsletter::class,
            ModelNewsletterLang::class,
            ModelNewsletterLangAttachment::class,
            ModelNewsletterType::class,
        ];
    }
}
