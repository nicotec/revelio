<?php

namespace Nicotec\EmailingBundle\EventSubscriber\ContextTemplate;

use Nicotec\EmailingBundle\EventListener\ContextTemplateEvent;
use Nicotec\EmailingBundle\Services\Directory;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Twig\TwigFunction;

/**
 * @example '<div>{{ languages_link()|raw }}</div>'
 */
class LanguageSubscriber implements EventSubscriberInterface, TypeInterface
{
    public function __construct(private Directory $directory)
    {
    }

    public function getTypeName(): ?string
    {
        return 'language';
    }

    public function getTypeDescription(): ?string
    {
        return 'language list';
    }

    public function addTwig(ContextTemplateEvent $event): void
    {
        $twig = $event->getTwig();
        $directory = $this->directory;
        $function = new TwigFunction('languages_link', function () use ($directory, $event) {
            $link = '';

            foreach ($event->getCampaign()->getCampaignLangs() as $key => $campaignLang) {
                if ($key > 0) {
                    $link .= ' / ';
                }

                $link .= '<a href="' . $this->directory->urlPreviewCampaignLangByReplace($campaignLang, $event->getRecipient()) . '" target="_blank">'
                    . $campaignLang->getLanguage()
                    . '</a>';
            }

            return $link;
        });

        $twig->addFunction($function);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ContextTemplateEvent::TWIG => 'addTwig',
        ];
    }
}
