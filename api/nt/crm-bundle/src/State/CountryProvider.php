<?php

namespace Nicotec\CrmBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Nicotec\CrmBundle\Entity\State\Country;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Intl\Countries;

class CountryProvider implements ProviderInterface
{
    public function __construct(private RequestStack $requestStack)
    {
    }

    /**
     * @return Country|Country[]
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Country|array
    {
        $locale = strstr($this->requestStack->getCurrentRequest()->getLocale(), '-', true);

        if (isset($uriVariables['id']) && $uriVariables['id']) {

            $name = Countries::getName(strtoupper($uriVariables['id']), $locale);
            $country = new Country();
            $country->id = $uriVariables['id'];
            $country->name = $name;
            $country->iso = $uriVariables['id'];

            return $country;
        } else {
            $list = [];
            foreach (Countries::getNames($locale) as $iso => $name) {
                $country = new Country();
                $country->id = $iso;
                $country->name = $name;
                $country->iso = $iso;

                $list[] = $country;
            }

            return $list;
        }
    }
}
