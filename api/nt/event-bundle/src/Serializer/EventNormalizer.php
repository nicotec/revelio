<?php

namespace Nicotec\EventBundle\Serializer;

use Nicotec\EventBundle\Entity\Event;
use Nicotec\EventBundle\Repository\EventRepository;
use Nicotec\EventBundle\Services\Directory;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\SerializerAwareInterface;
use Symfony\Component\Serializer\SerializerInterface;

final class EventNormalizer implements NormalizerInterface, DenormalizerInterface, SerializerAwareInterface
{
    public function __construct(private NormalizerInterface&DenormalizerInterface $decorated,
                                private EventRepository     $eventRepository,
                                private Directory           $directory,
    )
    {
    }

    public function getSupportedTypes(?string $format): array
    {
        return $this->decorated->getSupportedTypes($format);
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $this->decorated->supportsNormalization($data, $format, $context);
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        if ($object instanceof Event) {
            $data = $this->decorated->normalize($object, $format, $context);

            return $this->dataEvent($object, $data);
        }

        return $this->decorated->normalize($object, $format, $context);
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $this->decorated->supportsDenormalization($data, $type, $format, $context);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        return $this->decorated->denormalize($data, $type, $format, $context);
    }

    public function setSerializer(SerializerInterface $serializer): void
    {
        if ($this->decorated instanceof SerializerAwareInterface) {
            $this->decorated->setSerializer($serializer);
        }
    }

    private function dataEvent(Event $event, array $data = []): array
    {
        $titles = [];
        foreach ($event->getEventLangs() as $eventLang) {
            $titles[] = [
                'language' => $eventLang->getLanguage(),
                'subject' => $eventLang->getSubject(),
            ];
        }

        $color = 'dark';
        if ($event->getDateEventStart() > date_create()) {
            $color = 'success';
        }

        $className = 'bg-' . $color . ' text-white';
//         $data['style'] = 'background: #cc0000';
        //@todo
        $isLastPlaces = 0;

        $data['public'] = [
            'titles' => $titles,
            'urlImage' => $this->directory->getUrlEvent($event, '/' . $event->getImage()),
            'isOnline' => $this->eventRepository->isOnline($event),
            'isInscriptionOpen' => $this->eventRepository->isInscriptionOpen($event),
            'isInscriptionAvailable' => $this->eventRepository->isInscriptionAvailable($event),
            'isEnd' => $this->eventRepository->isEnd($event),
            'nbPerson' => $this->eventRepository->getNbPerson($event),
            'nbPreInscription' => $this->eventRepository->getNbPreInscription($event),
            'percentPreInscription' => $this->eventRepository->getPercentPreInscription($event),
            'nbInscription' => $this->eventRepository->getNbInscription($event),
            'percentInscription' => $this->eventRepository->getPercentInscription($event),
            'nbRemainingPlaces' => $this->eventRepository->getNbRemainingPlaces($event),
            'percentOccupancy' => $this->eventRepository->getPercentOccupancy($event),
            'isLastPlaces' => $isLastPlaces,
            'className' => $className,
        ];

        return $data;
    }

//    public function hasCacheableSupportsMethod(): bool
//    {
//        return true;
//    }
}
