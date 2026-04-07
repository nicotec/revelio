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
    public function __construct(private NormalizerInterface $decorated, private SearchMemoryExport $searchMemoryExport)
    {
    }

    public function supportsNormalization($data, $format = null): bool
    {
        return $this->decorated->supportsNormalization($data, $format);
    }

    public function normalize($object, $format = null, array $context = []): array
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

    public function supportsDenormalization($data, $type, $format = null): bool
    {
        return $this->decorated->supportsDenormalization($data, $type, $format);
    }

    public function denormalize($data, string $type, string $format = null, array $context = [])
    {
        return $this->decorated->denormalize($data, $type, $format, $context);
    }

    public function setSerializer(SerializerInterface $serializer)
    {
        if ($this->decorated instanceof SerializerAwareInterface) {
            $this->decorated->setSerializer($serializer);
        }
    }
}
