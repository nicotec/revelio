<?php

namespace Nicotec\EmailingBundle\Services;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * https://geekflare.com/fr/geolocation-ip-api/
 * https://ip-api.com/docs/api:json#test
 * https://members.ip-api.com/#pricing
 * add in php.ini
 *
 * [browscap]
 * browscap=/[dir]/var/cache/browscap.ini
 */
class HeaderRead
{
    const LOOK_UP_URL_DEFAULT = 'http://ip-api.com/json/%s?fields=3399935';

    private array $browser = [];
    private ?string $lookUpUrl = null;
    private ?array $lookUps = null;
    private bool $isTest = false;

    public function __construct(private RequestStack $requestStack, private ?string $ntEmLookupApikey)
    {
    }

    private function getBrowserIni(string $name): mixed
    {
        if (!$this->browser) {
            $request = $this->requestStack->getCurrentRequest();

            if ($request) {
                $this->browser = get_browser(null, true);
            }
        }

        if (isset($this->browser[$name])) {
            return $this->browser[$name];
        }

        return null;
    }

    private function getLookUpUrl(): ?string
    {
        //$ip = '78.202.170.170';
        //$this->lookUpUrl = 'http://api.ipstack.com/' . $requestStack->getCurrentRequest()->getClientIp() . '?access_key=' . $ntEmLookupApikey;
        //$this->lookUpUrl = 'https://ipgeolocation.abstractapi.com/v1/?api_key =' . $ntEmLookupApikey . '&ip_address=' . $ip;

        if (!$this->lookUpUrl) {
            $request = $this->requestStack->getCurrentRequest();

            if ($request) {
                $ip = $request->getClientIp();

                if ($this->ntEmLookupApikey && $ip) {
                    $this->lookUpUrl = sprintf(self::LOOK_UP_URL_DEFAULT, $ip);
                }
            }
        }

        return $this->lookUpUrl;
    }

    public function getPlatform(): ?string
    {
        return $this->getBrowserIni('platform');
    }

    public function getBrowser(): ?string
    {
        return $this->getBrowserIni('browser');
    }

    public function getBrowserVersion(): ?string
    {
        return $this->getBrowserIni('version');
    }

    public function getAcceptLanguage()
    {
        return @current($this->requestStack->getCurrentRequest()->getLanguages());
    }

    public function getLanguage()
    {
        if (!$languageFilter = strstr($this->getAcceptLanguage(), '_', true)) {
            $languageFilter = $this->getAcceptLanguage();
        }

        return $languageFilter;
    }

    public function isMobile(): bool
    {
        if (@str_replace('?', '', $this->requestStack->getCurrentRequest()->headers->get('sec-ch-ua-mobile')) == 1) {
            return true;
        }

        return false;
    }

    public function getLookUps(?string $name = null): mixed
    {
        if (null === $this->lookUps && null !== $this->getLookUpUrl() && !$this->isTest) {
            $client = HttpClient::create();
            /** @var ResponseInterface $response */
            $response = $client->request('GET', $this->getLookUpUrl());

            if (@$response->toArray()['status'] === 'success') {
                $this->lookUps = $response->toArray();
            } else {
                $this->isTest = true;
            }
        }

        if (!$this->lookUps) {
            return null;
        }

        if (isset($this->lookUps[$name])) {
            return $this->lookUps[$name];
        }

        return null;
    }

    public function isGeoIp(): bool
    {
        return (bool)$this->getLookUps();
    }

    public function isProxy(): bool
    {
        return (bool)$this->getLookUps('proxy');
    }

    public function getLatitude(): ?float
    {
        return $this->getLookUps('lat');
    }

    public function getLongitude(): ?float
    {
        return $this->getLookUps('lon');
    }

    public function getContinent(): ?string
    {
        return $this->getLookUps('continent');
    }

    public function getContinentCode(): ?string
    {
        return $this->getLookUps('continentCode');
    }

    public function getCountry(): ?string
    {
        return $this->getLookUps('country');
    }

    public function getCountryCode(): ?string
    {
        return $this->getLookUps('countryCode');
    }

    public function getRegion(): ?string
    {
        return $this->getLookUps('region');
    }

    public function getRegionName(): ?string
    {
        return $this->getLookUps('regionName');
    }

    public function getCity(): ?string
    {
        return $this->getLookUps('city');
    }

    public function getZipcode(): ?string
    {
        return $this->getLookUps('zip');
    }
}
