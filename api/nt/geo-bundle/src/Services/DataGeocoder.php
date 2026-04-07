<?php

namespace Nicotec\GeoBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Geocoder\Exception\InvalidServerResponse;
use Geocoder\Exception\QuotaExceeded;
use Geocoder\Model\Address;
use Geocoder\Model\AddressCollection;
use Geocoder\ProviderAggregator;
use Geocoder\Query\GeocodeQuery;
use Nicotec\GeoBundle\Entity\Location;
use Nicotec\GeoBundle\Filter\StandardPostal;
use Symfony\Component\Intl\Countries;

class DataGeocoder
{
    const HttpAdapterException = 'HttpAdapterException';
    const Exception = 'Exception';

    private $lr;
    private $geocodeErrors = [];
    private $isActiveGeocode = true;

//    public function __construct(private EntityManagerInterface $em, private ProviderAggregator $geocoder)
    public function __construct(private EntityManagerInterface $em)
    {
//        $this->em = $em;
//        $this->geocoder = $geocoder;

        $this->lr = $em->getRepository(Location::class);
    }

    public function setGeocodeErrors(string $addressString): void
    {
        $this->geocodeErrors[] = $addressString;
    }

    public function isActiveGeocode(): bool
    {
        return $this->isActiveGeocode;
    }

    public function setIsActiveGeocode(bool $bool): void
    {
        $this->isActiveGeocode = $bool;
    }

    private function hasGeocodeErrors(?string $addressString): bool
    {
        if (false !== array_search($addressString, $this->geocodeErrors)) {
            return true;
        }

        return false;
    }

    public function getGeocodeFirst(?string $addressString): ?\Geocoder\Location
    {
        if (!$addressString) {
            return null;
        }

        if ($this->isActiveGeocode) {
            if ($this->hasGeocodeErrors($addressString)) {
                return null;
            }

            try {
                \usleep(200000);

//                $addressCollection = $this->geocoder->geocode($addressString);
                $addressCollection = $this->geocoder->geocodeQuery(GeocodeQuery::create($addressString));
                /* @var $addressCollection AddressCollection */
                if ($addressCollection->count()) {
                    return $addressCollection->first();
                }
            } catch (InvalidServerResponse $exc) {
                $this->setGeocodeErrors($addressString);
            } catch (QuotaExceeded $exc) {
                $this->setIsActiveGeocode(false);
            } catch (\Exception $exc) {
                $this->setGeocodeErrors('Administrative level 4 is defined twice');
            }
        }

        return null;
    }

    public function getCoordsByAll(?string $countryCode, ?string $postalCode, ?string $locality): ?Location
    {
        $c = $this->getCountryCode($countryCode);
        $p = $this->transformPostalCode($postalCode);
        $ls = $this->transformLocality($locality, $c);

        if (!$c && $p && $ls) {
            $c = $this->findCountryCodeBy($p, $ls);
            if (!$c) {
                return null;
            }
        }

        /**
         * - Avec code postal: recherche sur fichier complet
         */
        if ($p) {
            if ($exist = $this->getCoordsByPostalCodeAndLocality($c, $p, $ls)) {
                return $exist;
            }
        }

        $isLsSeconde = false;
        if (!$ls) {
            $localityExist = $this->getCoordsByPostalCode($c, $p);
            if ($localityExist) {
                $isLsSeconde = true;
                $ls = $localityExist->getLocalitySlug();
            }
        }

        /**
         * 99,9%
         * Seul les villes sans arrondissement peuvent être localisées par le nom
         * Exemple on ne peut pas définir 75001 ou 75020 pour PARIS sans avoir le code postal
         *
         * 0.1%
         * Par contre seul les villes avec arrondissement peuvent être localisées avec le seul code postal
         * ex: 75016 sans la locality -> obligatoirement Paris
         */
        if (false === StandardPostal::isDistrict($c, $ls) && false === $isLsSeconde) {
            if ($exist = $this->getCoordsByLocality($c, $ls)) {
                return $exist;
            }
        } elseif (true === StandardPostal::isDistrict($c, $ls)) {
            if ($exist = $this->getCoordsByPostalCode($c, $p)) {
                return $exist;
            }
        }

        return null;
    }

    public function getCoordsByPostalCodeAndLocality(?string $countryCode, ?string $postalCode, ?string $locality): ?Location
    {
        $c = $this->getCountryCode($countryCode);
        $p = $this->transformPostalCode($postalCode);
        $ls = $this->transformLocality($locality, $c);

        if ($c && $p && $ls) {
            /** @var Location $location */
            $location = $this->lr->findOneBy(['countryCode' => $c, 'postalCode' => $p, 'localitySlug' => $ls]);

            return $location;
        }

        return null;
    }

    public function getCoordsByPostalCode(?string $countryCode, ?string $postalCode): ?Location
    {
        $c = $this->getCountryCode($countryCode);
        $p = $this->transformPostalCode($postalCode);

        if ($c && $p) {
            return $this->lr->findOneBy(['countryCode' => $c, 'postalCode' => $p]);
        }

        return null;
    }

    public function getCoordsByLocality(?string $countryCode, ?string $locality): ?Location
    {
        $c = $this->getCountryCode($countryCode);
        $ls = $this->transformLocality($locality, $c);

        if ($c && $ls) {
            $result = $this->lr->findOneBy(['countryCode' => $c, 'localitySlug' => $ls]);
            if ($result) {
                return $result;
            }
        }

        return null;
    }

    public function findCountryCodeBy(?string $postalCode, ?string $locality): ?string
    {
        $p = $this->transformPostalCode($postalCode);
        $ls = $this->transformLocality($locality);

        if ($p && $ls) {
            if ($exist = $this->lr->findOneBy(['postalCode' => $p, 'localitySlug' => $ls])) {
                return $exist->getCountryCode();
            }
        }

        if (!$p && $ls) {
            if ($exist = $this->lr->findOneBy(['localitySlug' => $ls])) {
                return $exist->getCountryCode();
            }
        }

        return null;
    }

    public function addAddress(Address $address): array
    {
        if ($this->isActiveGeocode === false) {
            return [
                'error'             => true,
                'error_description' => 'NO ADD IN FILE **QuotaExceeded**: ' . $this->getAdresseToString($address),
            ];
        }

        $addressSearchs = [];
        if ($address->getLocality()) {
            $addressSearchs[] = $address->getLocality();
        }
        if ($address->getPostalCode()) {
            $addressSearchs[] = $address->getPostalCode();
        }
        if ($address->getCountry()) {
            $addressSearchs[] = $address->getCountry()->getCode();
        }

        $addressSearch = implode(', ', $addressSearchs);

        /**
         * obliger de garder le code postal car GOOGLE ne renvoie pas le code postal
         * lorqu'on cherche sur une ville avec une adresse vide et son code postal
         */
        $postalCodeInitial = $address->getPostalCode();

        //si l'adresse n'a pas encore été cherchée et mise en erreur
        if ($this->hasGeocodeErrors($addressSearch)) {
            return [
                'error'             => true,
                'error_description' => 'NO ADD IN FILE **NoResult (exist)**: ' . $addressSearch,
            ];
        }

        /* @var $ag Address */
        $ag = $this->getGeocodeFirst($addressSearch);

        if (!$ag) {
            return [
                'error'             => true,
                'error_description' => 'NO ADD IN FILE **NoResult**: ' . $addressSearch,
            ];
        }

        if (!@$ag->getCountry()->getCode() ||
            !@$ag->getCoordinates()->getLatitude() ||
            !@$ag->getCoordinates()->getLongitude() ||
            !$ag->getLocality()
        ) {
            $this->setGeocodeErrors($addressSearch);

            return [
                'error'             => true,
                'error_description' => 'NO ADD IN FILE **IMCOMPLET**: ' . $addressSearch . $this->getAdresseToString($ag),
            ];
        }

        $error = false;
        if ($postalCodeInitial) {
            if ($exist = $this->getCoordsByPostalCodeAndLocality(@$ag->getCountry()->getCode(), $postalCodeInitial, $ag->getLocality())) {
                $error = 1;
            }
        } elseif ($exist = $this->getCoordsByLocality(@$ag->getCountry()->getCode(), $ag->getLocality())) {
            $error = 2;
        }

        if ($error) {
            return [
                'error'             => true,
                'error_description' => 'NO ADD IN FILE **EXIST TYPE ' . $error . '** (' . $exist->getId() . '): ' . $addressSearch . $this->getAdresseToString($ag) . $this->getAdresseToString($address),
            ];
        }

        $agcc = $this->getCountryCode(@$ag->getCountry()->getCode());

        /** @var Location $l */
        $l = $this->om->createModel(Location::class);
        $this->om->persist($l);

        $l->setCountryCode($agcc);
        $l->setLocality($ag->getLocality());
        $l->setLocalitySlug($this->transformLocality($ag->getLocality(), $agcc));
        $l->setLatitude(@$ag->getCoordinates()->getLatitude());
        $l->setLongitude(@$ag->getCoordinates()->getLongitude());

        if ($postalCodeInitial) {
            $l->setPostalCode($this->transformPostalCode($postalCodeInitial));
        } else {
            $l->setPostalCode(null);
        }

        $this->om->flush();
        $this->om->clear();

        return [
            'error'             => false,
            'error_description' => '**OK** ADD IN FILE ZIPCODE: ' . $addressSearch . $this->getAdresseToString($ag),
        ];
    }

    public function getAdresseToString(Address $address): string
    {
        $country = $address->getCountry() ? $address->getCountry()->getCode() : null;
        $latitude = $address->getCoordinates() ? $address->getCoordinates()->getLatitude() : null;
        $longitude = $address->getCoordinates() ? $address->getCoordinates()->getLongitude() : null;;

        return ' (' . $address->getStreetNumber() .
            ', ' . $address->getStreetName() .
            ', ' . $address->getLocality() .
            ', ' . $address->getPostalCode() .
            ', ' . $country .
            ' [' . $latitude .
            '/' . $longitude .
            '])';
    }

    private function transformLocality(?string $postalCode, ?string $countryCode = null): ?string
    {
        return StandardPostal::transformLocality($countryCode, $postalCode);
    }

    private function transformPostalCode(?string $postalCode): ?string
    {
        return StandardPostal::transformPostalCode($postalCode);
    }

    private function getCountryCode(?string $alpha): ?string
    {
        $alpha = strtoupper(trim($alpha));

        if (strlen($alpha) === 3) {
            try {
                return Countries::getAlpha2Code($alpha);
            }
            catch (\Exception $e){
                return null;
            }
        } elseif (strlen($alpha) === 2) {
            if (Countries::exists($alpha)) {
                return $alpha;
            }

            return null;
        }

        return null;
    }
}
