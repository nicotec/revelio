<?php

namespace Nicotec\EmailingBundle\Serializer;

use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Repository\CampaignRepository;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\SerializerAwareInterface;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @deprecated et supprimer nt/emailing-bundle/config/services.yaml -> service : CampaignNormalizer
 *
 */
final class CampaignNormalizer /*implements NormalizerInterface, SerializerAwareInterface*/
{
    public function __construct(private NormalizerInterface $decorated, private CampaignRepository $campaignRepository)
    {
    }

    public function supportsNormalization($data, $format = null): bool
    {
        return $data instanceof Campaign;
    }

    public function normalize($object, $format = null, array $context = [])
    {
        $data = $this->decorated->normalize($object, $format, $context);

        return $this->dataCampaign($object, $data);
    }

    public function setSerializer(SerializerInterface $serializer)
    {
        if ($this->decorated instanceof SerializerAwareInterface) {
            $this->decorated->setSerializer($serializer);
        }
    }

    private function dataCampaign(object $campaign, array $data = []): array
    {
        /** @var Campaign $campaign */
        if (is_array($data)) {
            $titles = [];
            foreach ($campaign->getCampaignLangs() as $campaignLang) {
                $titles[] = [
                    'language' => $campaignLang->getLanguage(),
                    'subject' => $campaignLang->getSubject(),
                ];
            }

            $data['titles'] = $titles;
            $data['statistics'] = $this->campaignRepository->getStat_Donut($campaign)->toArray();
        }

        return $data;
    }

    public function hasCacheableSupportsMethod(): bool
    {
        return true;
    }
}
