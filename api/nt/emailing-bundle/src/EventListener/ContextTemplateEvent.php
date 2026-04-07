<?php

namespace Nicotec\EmailingBundle\EventListener;

use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\Recipient;
use Symfony\Component\HttpFoundation\ParameterBag;
use Symfony\Contracts\EventDispatcher\Event;
use Twig\Environment;

class ContextTemplateEvent extends Event
{
    public const NAME = 'em.context.replace';
    public const TWIG = 'em.context.twig';

    public function __construct(private CampaignLang $campaignLang,
                                private Recipient    $recipient,
                                private Environment  $twig,
                                private ParameterBag $parameterBag,
    )
    {
    }

    public function getCampaign(): Campaign
    {
        return $this->campaignLang->getCampaign();
    }

    public function getCampaignLang(): CampaignLang
    {
        return $this->campaignLang;
    }

    public function getRecipient(): Recipient
    {
        return $this->recipient;
    }

    public function getParameterBag(): ParameterBag
    {
        return $this->parameterBag;
    }

    public function getTwig(): Environment
    {
        return $this->twig;
    }
}
