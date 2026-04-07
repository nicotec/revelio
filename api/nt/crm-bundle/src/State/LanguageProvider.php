<?php

namespace Nicotec\CrmBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Nicotec\CrmBundle\Entity\State\Language;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Intl\Countries;

class LanguageProvider implements ProviderInterface
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    /**
     * @return Language|Language[]
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Language|array
    {
        $locale = strstr($this->requestStack->getCurrentRequest()->getLocale(), '-', true);

        if (isset($uriVariables['id']) && $uriVariables['id']) {
            $name = Countries::getName(strtolower($uriVariables['id']), $locale);
            $language = new Language();
            $language->id = $uriVariables['id'];
            $language->name = $name;
            $language->iso = $uriVariables['id'];

            return $language;
        } else {
            $list = [];
            foreach (Countries::getNames($locale) as $iso => $name) {
                $language = new Language();
                $language->id = $iso;
                $language->name = $name;
                $language->iso = $iso;

                $list[] = $language;
            }

            return $list;
        }
    }
}
