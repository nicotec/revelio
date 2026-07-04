<?php

namespace Nicotec\EmailingBundle\Serializer;

use Nicotec\CrmBundle\Services\Search\SearchMemoryExport;
use Nicotec\EmailingBundle\Doctrine\Filter\EmailValidFilter;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\SerializerAwareInterface;
use Symfony\Component\Serializer\SerializerInterface;

class EmailingNormalizer implements NormalizerInterface, DenormalizerInterface, SerializerAwareInterface
{
    public function __construct(private NormalizerInterface&DenormalizerInterface $decorated, private SearchMemoryExport $searchMemoryExport)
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
        $data = $this->decorated->normalize($object, $format, $context);
        if (isset($data["hydra:search"])) {
            if ($sme = $this->searchMemoryExport->getCurrent(EmailValidFilter::FILTER_NAME)) {
                $data["hydra:search"]["hydra:emailing"] = $sme->getId();
                $this->searchMemoryExport->saveNbResult(EmailValidFilter::FILTER_NAME, (int)$data['hydra:totalItems']);
            }
        }
        return $data;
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
}
