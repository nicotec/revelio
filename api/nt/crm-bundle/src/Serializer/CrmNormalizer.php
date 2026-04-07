<?php

namespace Nicotec\CrmBundle\Serializer;

use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;

class CrmNormalizer /*implements NormalizerInterface, NormalizerAwareInterface*/
{
    use NormalizerAwareTrait;

    private const ALREADY_CALLED = 'ALREADY_CALLED';

    public function normalize($object, $format = null, array $context = []): array
    {
        $context[self::ALREADY_CALLED] = true;

        if (isset($context["hydra:search"])) {
            $hydraSearchOrders = [];
            $hydraSearchFilters = [];
            foreach ($context["hydra:search"]['hydra:mapping'] as $mapping) {
                if (!str_starts_with($mapping['variable'], 'properties[')) {
                    if (str_starts_with($mapping['variable'], 'order[')) {
                        $hydraSearchOrders[] = $mapping['property'];
                    } else {
                        $hydraSearchFilters[$mapping['property']] = $mapping['property'];
                    }
                }
            }

            $context["hydra:search"]["hydra:orders"] = $hydraSearchOrders;
            $context["hydra:search"]["hydra:filters"] = array_values($hydraSearchFilters);

        }

        return $this->normalizer->normalize($object, $format, $context);
    }

    public function supportsNormalization($data, $format = null, array $context = []): bool
    {
        if (isset($context[self::ALREADY_CALLED])) {
            return false;
        }

        return true;
    }
}
