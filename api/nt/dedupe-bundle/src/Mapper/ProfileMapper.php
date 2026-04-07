<?php

namespace Nicotec\DedupeBundle\Mapper;

use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Contracts\Translation\TranslatorInterface;

class ProfileMapper
{
    private int $count = 0;
    private ArrayCollection $profileConfigs;

    public function __construct(private TranslatorInterface $translator, private string $domain, private string $locale)
    {
        $this->profileConfigs = new ArrayCollection();
    }

    public function add(string $slug, array $firstAttributes, int $percentSimilar, array $lastAttributes, int $percentResultAuthorize): self
    {
        $transName = $this->translator->trans($slug, [], $this->domain, $this->locale);

        $profileConfig = new ProfileConfig();
        $profileConfig->setSlug($slug);
        $profileConfig->setName($transName);
        $profileConfig->setFirstAttributes($firstAttributes);
        $profileConfig->setPercentSimilar($percentSimilar);
        $profileConfig->setLastAttributes($lastAttributes);
        $profileConfig->setPercentResultAuthorize($percentResultAuthorize);

        $this->profileConfigs->set($slug, $profileConfig);

        return $this;
    }

    /**
     * @return ProfileConfig[]|ArrayCollection
     */
    public function getProfileConfigs(): ArrayCollection
    {
        return $this->profileConfigs;
    }

    public function getProfileConfigsList(): array
    {
        return array_values($this->getProfileConfigs()->toArray());
    }
}
