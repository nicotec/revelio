<?php

namespace Nicotec\EmailingBundle\EventSubscriber\ContextTemplate;

use Nicotec\EmailingBundle\EventListener\ContextTemplateEvent;
use Nicotec\EmailingBundle\Services\Directory;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class OpenGifSubscriber implements EventSubscriberInterface, TypeInterface
{
    public function __construct(private readonly Directory $directory)
    {
    }

    public function getTypeName(): ?string
    {
        return null;
    }

    public function getTypeDescription(): ?string
    {
        return null;
    }

    public function setParameter(ContextTemplateEvent $event): void
    {
        $event->getParameterBag()->set(Directory::NAME_OPEN_TWIG,
            $this->directory->urlOpenCampaignLang($event->getRecipient()));
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ContextTemplateEvent::NAME => 'setParameter',
        ];
    }
}
