<?php

namespace Nicotec\DedupeBundle\Calculation;

use Doctrine\Persistence\ObjectRepository;
use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Nicotec\DedupeBundle\Mapper\ModelConfig;
use Nicotec\DedupeBundle\Model\FusionRepositoryInterface;
use Nicotec\DedupeBundle\Entity\Profile;
use Pagerfanta\Adapter\ArrayAdapter;
use Pagerfanta\Pagerfanta;

class AssemblyResult
{
    private ?array $fusions;
    private array $data = [];
    private ?array $fusionIds;
    private int $percentMin = 0;
    private ?array $results;

    public function __construct(private DedupeManager $om, private Profile $profile, private ModelConfig $modelConfig)
    {
    }

    public function getProfile(): Profile
    {
        return $this->profile;
    }

    public function getPercentMin(): int
    {
        return $this->percentMin;
    }

    public function setPercentMin($percentMin = false): self
    {
        $this->percentMin = (int)$percentMin;

        return $this;
    }

    /**
     * Injection de date manuellement
     */
    public function setFusions(array $fusions): void
    {
        $this->fusions = $fusions;
    }

    /**
     * Retourne la requête tel quel sans filtrage
     */
    public function getArrayFusions(): array
    {
        return $this->fusions;
    }

    public function findFusionsByIsNoValid($percentMin = 100): self
    {
        $this->setPercentMin($percentMin);
        $this->fusions = $this->getRepositoryFusion()->byIsNoValid($this->profile, $this->percentMin);

        $this->getQuery();

        return $this;
    }

    public function findFusionsByIsValid(): self
    {
        $this->fusions = $this->getRepositoryFusion()->byIsValid($this->profile);

        $this->getQuery();

        return $this;
    }

    private function getQuery(): self
    {
        $this->assembly($this->fusions, $this->percentMin, $this->data, false);

        return $this;
    }

    public function setFilterByData(?array $data): self
    {
        $this->data = $data;

        return $this;
    }

    /**
     * @todo performance avec $paginator->getIterator()
     *
     * $paginator = new Paginator($qb, $fetchJoinCollection = false);
     * return   $paginator->getIterator()->;
     * return $paginator;
     * $dql = $qb->getQuery()->setParameter('nom', 'vidal')->getDql();
     * $results = $this->om->createQuery($dql)->iterate();
     *
     */
    public function getPager(int $currentPage = 1, int $maxPerPage = 20): Pagerfanta
    {
        if (!$currentPage) {
            $currentPage = 1;
        }

        if (!$maxPerPage || $maxPerPage > 200) {
            $maxPerPage = 20;
        }

        $this->assembly($this->fusions, $this->percentMin, $this->data, true, true, $currentPage, $maxPerPage);

        $adapter = new ArrayAdapter($this->results);
        $pager = new Pagerfanta($adapter);
        $pager->setMaxPerPage($maxPerPage);
        $pager->setCurrentPage($currentPage);

        return $pager;
    }

    public function getRepositoryFusion(): FusionRepositoryInterface|ObjectRepository
    {
        return $this->om->getRepository(Fusion::class);
    }

    public function getCounts(): array
    {
        $rf = $this->getRepositoryFusion();

        return [
            'total' => $rf->countTotal($this->profile),
            'noDealings' => $rf->countNoDealings($this->profile),
            'isOk' => $rf->countIsOk($this->profile),
            'isNotOk' => $rf->countIsNotOk($this->profile),
            'results' => $rf->countResults($this->profile, $this->percentMin),
        ];
    }

    private function assembly($fusions, int $percentMin, array $datas = [], bool $isHydrate = true, bool $isPage = false, int $currentPage = 0, int $maxPerPage = 0): void
    {
        //@todo probleme de performance: faire avec un iterator au lieu ini_set('memory_limit', 'xxxxxM');
        $allDetects = [];
        foreach ($fusions as $fusion) {
            $allDetects[$fusion['idModelKeep']][] = [
                'idModelDelete' => $fusion['idModelDelete'],
                'fusionId' => $fusion['id'],
                'percent' => $fusion['percent'],
                'isLock' => $fusion['isLock'],
                'lockCode' => $fusion['lockCode'],
            ];
        }

        $results = [];
        $a = 0;

        $detectFilters = [];
        foreach ($allDetects as $resultId => $detects) {
            $infoFilters = [];
            foreach ($detects as $infos) {
                if ($datas) {
                    if (false !== array_search($infos['idModelDelete'], $datas)) {
                        $infoFilters[] = $infos;
                    }
                } else {
                    if ($infos['percent'] >= $percentMin) {
                        $infoFilters[] = $infos;
                    }
                }
            }

            if ($infoFilters) {
                $detectFilters[$resultId] = $infoFilters;
            }
        }

        $start = false;
        $end = false;
        if ($isPage) {
            $start = ($currentPage * $maxPerPage) - $maxPerPage;
            $end = $start + $maxPerPage;
        }

        $this->fusionIds = [];
        foreach ($detectFilters as $resultId => $detects) {
            $isDataPager = true;
            if ($isPage === true) {
                if ($a < $start || $a >= $end) {
                    $isDataPager = false;
                }
            }

            $detectFinals = [];
            $data = ($isDataPager && $isHydrate) ? $this->om->find($this->modelConfig->getClass(), $resultId) : null;

            /**
             * 'percent' => 100 par defaut pour le moment
             *  car on ne fait que des comparaisons avec des 100% en étape 1
             */
            $detectFinals[] = [
                'idModelDelete' => $resultId,
                'data' => $data,
                'num' => $a + 1,
                'percent' => 100,
            ];

            foreach ($detects as $infos) {
                $data = ($isDataPager && $isHydrate) ? $this->om->find($this->modelConfig->getClass(), $infos['idModelDelete']) : null;

                $this->fusionIds[] = $infos['fusionId'];

                $detectFinals[] = [
                    'data' => $data,
                    'idModelDelete' => $infos['idModelDelete'],
                    'fusionId' => $infos['fusionId'],
                    'percent' => $infos['percent'],
                    'isLock' => $infos['isLock'],
                    'lockCode' => $infos['lockCode'],
                ];
            }

            $results[$a] = $detectFinals;

            $a++;
        }

        $this->results = $results;
    }

    public function getArrayResults(): array
    {
        return $this->results;
    }

    public function getFusionIds(): array
    {
        return $this->fusionIds;
    }
}
