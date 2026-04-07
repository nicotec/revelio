<?php

namespace Nicotec\EmailingBundle\Services;

use Nicotec\EmailingBundle\Mercure\InterfaceEmailingTopic;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Serializer\SerializerInterface;

readonly class MessageBusEmailing
{
    public function __construct(
        private MessageBusInterface $bus,
        private RequestStack        $requestStack,
        private SerializerInterface $serializer,
        private Security            $security,
        private ?string             $ntEmDomainFull,
    )
    {
    }

    public function publish(InterfaceEmailingTopic $emailingTopic, bool $isPrivate = false): void
    {

        $update = new Update($this->getUrl($emailingTopic->getTopic(), $isPrivate),
            $this->serializer->serialize($emailingTopic, 'json'),
            $isPrivate);

        $this->bus->dispatch($update);
    }

    public function getUrl(string $topic, bool $isPrivate = false): string
    {
        $url = ($this->ntEmDomainFull) ?
            'https://' . $this->ntEmDomainFull : $this->requestStack?->getCurrentRequest()->getSchemeAndHttpHost();

        $user = $isPrivate ? '/' . $this->security->getUser()->getId() : '';

        return $url . $user . $topic;
    }

    public function dispatch(object $message, array $stamps = []): Envelope
    {
        return $this->bus->dispatch($message, $stamps);
    }
}
