<?php

namespace Nicotec\EmailingBundle\EventSubscriber\ContextTemplate;

use Nicotec\EmailingBundle\EventListener\ContextTemplateEvent;
use Nicotec\EmailingBundle\Services\Directory;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class PreviewSubscriber implements EventSubscriberInterface, TypeInterface
{
    public function __construct(private Directory $directory)
    {
    }

    public function getTypeName(): ?string
    {
        return 'preview';
    }

    public function getTypeDescription(): ?string
    {
        return 'preview email';
    }

    public function setParameter(ContextTemplateEvent $event): void
    {
        $event->getParameterBag()->set($this->getTypeName(),
            $this->directory->urlPreviewCampaignLangByReplace($event->getCampaignLang(), $event->getRecipient()));
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ContextTemplateEvent::NAME => 'setParameter',
        ];
    }
}
