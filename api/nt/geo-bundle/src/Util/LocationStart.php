<?php

namespace Nicotec\GeoBundle\Util;

use DateInterval;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Geocoder\Model\Address;
use Nicotec\GeoBundle\Entity\NtGeoLocationTrait;
use Nicotec\GeoBundle\Manager\Query;
use Nicotec\GeoBundle\Services\DataGeocoder;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class LocationStart
{
    private ?OutputInterface $output;
    private bool $isResetErrorLocation;
    private bool $isActiveDebug = false;

    public function __construct(private DataGeocoder $dataGeocoder, private EntityManagerInterface $em, private TranslatorInterface $translator, private ModelAttribute $ma, private Query $query)
    {
    }

    public function inMemoryOnly(): self
    {
        $this->dataGeocoder->setIsActiveGeocode(false);

        return $this;
    }

    public function setIsActiveDebug($isActiveDebug = false): self
    {
        $this->isActiveDebug = $isActiveDebug;

        return $this;
    }

    public function setResetErrorLocation(): self
    {
        $this->isResetErrorLocation = true;

        return $this;
    }

    public function getOutput(): ?OutputInterface
    {
        return $this->output;
    }

    private function writeln($text)
    {
        if ($this->getOutput() && $this->isActiveDebug) {
            $this->getOutput()->writeln($text);
        }
    }

    public function execute(OutputInterface $output = null)
    {
        $this->output = $output;

        if ($this->getOutput()) {
            $style = new OutputFormatterStyle('white', 'blue');
            $this->output->getFormatter()->setStyle('before', $style);
            $style2 = new OutputFormatterStyle('black', 'green');
            $this->output->getFormatter()->setStyle('success', $style2);
            $style3 = new OutputFormatterStyle('black', 'yellow');
            $this->output->getFormatter()->setStyle('system', $style3);
        }

        $UcAddress = ucfirst($this->ma->getAddress());
        $UcLocality = ucfirst($this->ma->getLocality());
        $UcCodePostal = ucfirst($this->ma->getZipCode());
        $UcCountryCode = ucfirst($this->ma->getCountryCode());
        $p = $this->ma->getAttr(ModelAttribute::ATTR_COUNTRY_CODE);

        if ($this->isResetErrorLocation) {
            $this->query->resetErrorLocation();
        }

        $this->query->iniBddImportLocation();

        /**
         * @todo faire avec PagerFanta slice
         */
        $results = $this->query->getArrayResultToUpdateLocation();
        $countResults = count($results);

        $progress = false;
        if ($this->getOutput() && $this->isActiveDebug === false) {
            $progress = new ProgressBar($this->getOutput(), $countResults);
            $progress->start();
        }

        $a = 0;
        $ok = 0;
        $notOk = 0;
        $key = 0;
        $dateint = new DateInterval('PT60S');
        foreach ($results as $result) {
            if (isset($datetime)) {
                unset($datetime);
            }

            $datetime = new DateTime();

            $a++;
            if ($this->getOutput() && $this->isActiveDebug === false) {
                $progress->advance();
            }

            //éviter le décalage d'une seconde avec un éventuel event @PreUdate de Doctrine
            $datetime->setTimestamp(time());
            $datetime->add($dateint);

            $geocodeAddresses = [];

            $this->em->flush();
            $this->em->clear();

            $this->writeln('<info>' . $a . '/' . $countResults . ' - id: ' . $result['id'] . '</info>');

            /** @var NtGeoLocationTrait $model */
            $model = $this->query->find($result['id']);

            if (!$model) {
                $this->writeln('<error>ID no exist: ' . $result['id'] . '</error>');
                continue;
            }

            //si $countryCode ManyToOne
            $countryCode = false;
            if (isset($p['type']) == 'collection') {
                $country = $model->{'get' . $UcCountryCode}();
                if ($country) {
                    $countryCode = $country->{'get' . ucfirst($p['options']['name'])}();
                }
            } else {
                $countryCode = $model->{'get' . $UcCountryCode}();
            }

            $locality = $model->{'get' . $UcLocality}();
            $postalCode = $model->{'get' . $UcCodePostal}();

            if ($model->{'get' . $UcAddress}()) {
                $geocodeAddresses[] = $model->{'get' . $UcAddress}();
            }

            if ($postalCode) {
                $geocodeAddresses[] = $postalCode;
            }

            if ($locality) {
                $geocodeAddresses[] = $locality;
            }

            if ($countryCode) {
                $geocodeAddresses[] = $countryCode;
            }

            $textAddress = trim(implode(',', $geocodeAddresses), ',');
            $geoResumeOrigin = $model->getNtGeoResume();

            //si l'adresse n'a pas changé et surtout qu'il a déjà eut une localisation
            similar_text($geoResumeOrigin, $textAddress, $percent);
            if ($percent == 100) {
                $model->setNtGeoLocationAt($datetime);

                $this->writeln('<info>similar address</info>');

                continue;
            }

            //reset les infos pour la nouvelle recherche
            $model->setNtGeoLatitude(false);
            $model->setNtGeoLongitude(false);
            $model->setNtGeoInfo(false);
            $model->setNtGeoIsError(false);
            $model->setNtGeoIsPrecise(false);

            $location = $this->dataGeocoder->getCoordsByAll($countryCode, $postalCode, $locality);
            if ($location) {
                $model->setNtGeoLocationAt($datetime);
                $model->setNtGeoLatitude($location->getLatitude());
                $model->setNtGeoLongitude($location->getLongitude());
                $model->setNtGeoResume($textAddress);

                $this->writeln('<success>' . $this->translator->trans('nt_geo.success', [], 'geo') . ': ' . $countryCode . ', ' . $postalCode . ', ' . $locality . ' (' . $location->getLatitude() . '/' . $location->getLongitude() . ')</success>');
                $ok++;

                continue;
            }

            //A) si déjà désactiver
            if (!$this->dataGeocoder->isActiveGeocode()) {
                $model->setNtGeoInfo('nt_geo.address_quota_exceeded');

                $this->writeln('<error>' . $this->translator->trans('nt_geo.address_quota_memory', [], 'geo') . '</error>');
                $notOk++;

                continue;
            }

            if (count($geocodeAddresses) < 2) {
                $model->setNtGeoLocationAt($datetime);
                $model->setNtGeoIsError(true);
                $model->setNtGeoInfo('nt_geo.address_is_incomplete');

                $this->writeln('<error>' . $this->translator->trans('nt_geo.address_is_incomplete', [], 'geo') . ': ' . $textAddress . '</error>');
                $notOk++;

                continue;
            }

            $this->writeln('<system>Etape: ' . (++$key) . '/' . count($results) . ' - coords: ' . $model->getNtGeoLatitude() . '|' . $model->getNtGeoLongitude() . ' (id: ' . $model->getId() . ')</system>');
            $this->writeln('<system>BDD: ' . $textAddress . '</system>');

            /** @var Address $ga */
            $ga = $this->dataGeocoder->getGeocodeFirst($textAddress);

            //B) si getGeocodeFirst désactive la géo
            if (!$this->dataGeocoder->isActiveGeocode()) {
                $model->setNtGeoInfo('nt_geo.address_quota_exceeded');

                $this->writeln('<error>' . $this->translator->trans('nt_geo.address_quota_exceeded', [], 'geo') . '</error>');
                $notOk++;

                continue;
            }

            if ($ga instanceof Address) {
                $model->setNtGeoLocationAt($datetime);
                $model->setNtGeoLatitude($ga->getCoordinates()->getLatitude());
                $model->setNtGeoLongitude($ga->getCoordinates()->getLongitude());
                $model->setNtGeoResume($textAddress);
                $model->setNtGeoIsPrecise(true);

                if (!$model->{'get' . $UcCodePostal}() && $ga->getPostalCode()) {
                    $model->{'set' . $UcCodePostal}($ga->getPostalCode());
                }

                /**
                 * @deprecated avec Intl
                 * @todo faire avec intl
                 */
//                if ($ga->getPostalCode()) {
//                    if ($p['type'] == 'collection') {
//                        $modelCountryCode = $this->om->getRepository($p['options']['class'])->findOneBy([$p['options']['name'] => strtoupper(Alpha::getAlpha3ByAlpha2($ga->getCountryCode()))]);
//                        if ($modelCountryCode) {
////                            $model->{'set' . $UcCountryCode}($modelCountryCode);
//                        }
//                    } else {
////                        $model->{'set' . $UcCountryCode}($ga->getPostalCode());
//                    }
//                }

                $this->writeln('<success>GOOGLE: ' . $this->dataGeocoder->getAdresseToString($ga) . '</success>');

                $response = $this->dataGeocoder->addAddress($ga);

                $balise = $response['error'] ? 'error' : 'success';
                $this->writeln('<' . $balise . '>' . $response['error_description'] . '</' . $balise . '>');
                $ok++;

                continue;
            } elseif ($ga === DataGeocoder::HttpAdapterException) {
                $this->writeln('<error>GOOGLE: The adapter "curl" ("SSL connection timeout")</error>');

                continue;
            } else {
                $model->setNtGeoResume($textAddress);
                $model->setNtGeoLocationAt($datetime);

                //on réessaye du coup, mais juste avec le code postal s'il existe
                //pour au moins situer l'enregistrement même avec une adresse défectueuse
                if ($location = $this->dataGeocoder->getCoordsByPostalCode($countryCode, $postalCode)) {
                    $model->setNtGeoLatitude($location->getLatitude());
                    $model->setNtGeoLongitude($location->getLongitude());
                    $model->setNtGeoInfo('nt_geo.address_is_not_ok_but');

                    $this->writeln('<success>' . $this->translator->trans('nt_geo.address_is_not_ok_but', [], 'geo') . ': ' . $textAddress . '</success>');
                    $ok++;
                } else {
                    $model->setNtGeoInfo('nt_geo.address_is_not_ok');
                    $model->setNtGeoIsError(true);

                    $this->writeln('<error>' . $this->translator->trans('nt_geo.address_is_not_ok', [], 'geo') . ': ' . $textAddress . '</error>');
                    $notOk++;
                }

                continue;
            }
        }

        $this->em->flush();
        $this->em->clear();

        if ($this->getOutput() && $this->isActiveDebug === false) {
            $progress->finish();
            $this->output->writeln('');
        }

//        if ($key > 0) {
        $this->writeln('<info>RAPPORT: ' . ($key + 1) . '/' . count($results) . '</info>');
        $this->writeln('<question>OK: ' . $ok . '/' . count($results) . '</question>');
        $this->writeln('<question>KO: ' . $notOk . '/' . count($results) . '</question>');

//        }

        return [
            'nbResult' => count($results),
            'ok' => $ok,
            'notOk' => $notOk,
            'key' => $key,
        ];
    }
}
