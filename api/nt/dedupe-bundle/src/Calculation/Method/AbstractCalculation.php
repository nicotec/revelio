<?php

namespace Nicotec\DedupeBundle\Calculation\Method;

use Exception;
use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Nicotec\DedupeBundle\Mapper\Attribute;
use Nicotec\DedupeBundle\Mapper\ModelConfig;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Util\SimpleFunction;
use Symfony\Component\Stopwatch\Stopwatch;

abstract class AbstractCalculation implements CalculationInterface
{
    protected DedupeManager $om;
    protected string $queryName;
    private Stopwatch $stopwatch;
    private array $statPercent = [
        'index' => 0,
        'detect' => 0,
        'postDetect' => 0,
    ];
    private string $profileId;
    protected array $firstAttributes = [];
    protected array $lastAttributes = [];
    protected array $typeAttributes = [];
    protected int $percentSimilar = 100;
    protected int $percentResultAuthorize = 0;
    protected array $references = [];

    public function __construct(DedupeManager $dedupeManager, protected ModelConfig $modelConfig, protected bool $force = false)
    {
        $this->om = $dedupeManager;
        $this->stopwatch = new Stopwatch();
    }

    public function getProfile(): ?Profile
    {
        return $this->om->getRepository(Profile::class)->find($this->profileId);
    }

    public function setProfileId(string $profileId): void
    {
        $this->profileId = $profileId;
    }

    protected function getStopwatch(): Stopwatch
    {
        return $this->stopwatch;
    }

    protected function getAttribute(string $name): ?Attribute
    {
        if (isset($this->modelConfig->getAttributes()[$name])) {
            return $this->modelConfig->getAttributes()[$name];
        }

        return null;
    }

    public function setQueryName(string $queryName): self
    {
        $this->queryName = $queryName;

        return $this;
    }

    public function setFirstAttributes(array $firstAttributes, int $percentSimilar = 100): self
    {
        $this->firstAttributes = $firstAttributes;
        $this->percentSimilar = $percentSimilar;

        return $this;
    }

    public function setLastAttributes(array $lastAttributes, int $percentResultAuthorize = 50): self
    {
        $this->lastAttributes = $lastAttributes;
        $this->percentResultAuthorize = $percentResultAuthorize;

        return $this;
    }

    public function getArrayResult(): array
    {
        /** @var $query SimpleFunction */
        $query = $this->modelConfig->getQuerys()->get($this->queryName);

//        var_dump($this->modelConfig->getQuerys());
//        die;

        if (!$query) {
            throw new Exception('$queryName: ' . $this->queryName . ' no valid');
        }

        $this->om->getAdapter()->setQueryBuilder($query->getCallable());

        $attributesFinal = [];
        foreach ($this->firstAttributes as $fa) {
            $attributesFinal[$fa] = $fa;
        }
        foreach ($this->lastAttributes as $la) {
            $attributesFinal[$la] = $la;
        }

        return $this->om->getAdapter()->getArrayResult($attributesFinal, $this->modelConfig->getOptionsResolver());
    }

    public function execute(): void
    {
        $this->om->getRepository(Profile::class)->removeProfileObsoletes();

        $md5 = md5(
            implode(',', $this->firstAttributes)
            . implode(',', $this->lastAttributes)
            . $this->modelConfig->getClass()
            . $this->queryName
            . $this->percentSimilar
            . $this->percentResultAuthorize
        );

        /** @var Profile $profile */
        $profile = $this->om->getRepository(Profile::class)->findOneBy(['slug' => $md5]);

        $build = false;

        if ($profile && $this->force) {
            $this->om->remove($profile);
            $this->om->flush();
        }

        if (!$profile) {
            $profile = $this->om->createModel(Profile::class);
            $profile->setName('NULL');
            $profile->setModelName($this->modelConfig->getName());
            $profile->setSlug($md5);
            $profile->setFirstAttributes(serialize($this->firstAttributes));
            $profile->setPercentResultAuthorize($this->percentResultAuthorize);
            $profile->setLastAttributes(serialize($this->lastAttributes));
            $profile->setPercentSimilar($this->percentSimilar);
            $profile->setQueryName($this->queryName);

            $this->om->persist($profile);
            $this->om->flush();

            $build = true;
        }

        $this->profileId = $profile->getId();

        if ($build) {
            $this->addAutoSimilars();
            $this->postDetect();

            $this->modelConfig->getConfiguration()->postDetectEvent($this->getProfile());
        }
    }

    public function addSimilar(string $modelKeep, string $modelDelete, int $percent = 100, bool $isOK = false, bool $isNotOK = false): bool
    {
        if ($modelKeep === $modelDelete) {
            return false;
        }

        $attributeUpdate = $this->modelConfig->getOptionsResolver()->getAttributeUpdate();

        $inv = false;
        if ($modelKeep->{'get' . ucfirst($attributeUpdate)}() < $modelDelete->{'get' . ucfirst($attributeUpdate)}()
            || (
                $modelKeep->{'get' . ucfirst($attributeUpdate)}() == $modelDelete->{'get' . ucfirst($attributeUpdate)}()
                && $modelKeep->getId() < $modelDelete->getId() //@todo avec uuid impossible
            )
        ) {
            $inv = true;
        }

        if ($inv) {
            $modelKeepNe = $modelDelete;
            $modelDeleteNe = $modelKeep;
        } else {
            $modelKeepNe = $modelKeep;
            $modelDeleteNe = $modelDelete;
        }

        $fusion = $this->om->getRepository(Fusion::class)->findOneBy([
            'profile' => $this->getProfile(),
            'idModelKeep' => $modelKeepNe->getId(),
            'idModelDelete' => $modelDeleteNe->getId(),
        ]);

        if (!$fusion) {
            $fusion = $this->om->createModel(Fusion::class);
        }

        $fusion->setProfile($this->getProfile());
        $fusion->setPercent(round($percent, 2));
        $fusion->setIsOk($isOK);
        $fusion->setIsNotOk($isNotOK);
        $fusion->setIdModelKeep($modelKeepNe->getId());
        $fusion->setModelKeepUpdated($modelKeepNe->{'get' . ucfirst($attributeUpdate)}());
        $fusion->setIdModelDelete($modelDeleteNe->getId());
        $fusion->setModelDeleteUpdated($modelDeleteNe->{'get' . ucfirst($attributeUpdate)}());

        $this->om->persist($fusion);
        $this->om->flush();

        return true;
    }

    private function getIdModelKeepCal(string $idModelKeep, string $idModelDelete): string
    {
        $idModelKeepCal = $idModelKeep;

        $existKeepDel = $this->om->getRepository(Fusion::class)->findOneBy([
            'profile' => $this->getProfile(),
            'idModelDelete' => $idModelKeep,
        ]);

        if ($existKeepDel) {
            $idModelKeepCal = $this->getIdModelKeepCal($existKeepDel->getIdModelKeep(), $idModelDelete);
        }

        return $idModelKeepCal;
    }

    /**
     * Détecte les doublons moins bien placé en pourcentage et les supprimes
     */
    public function postDetect(): void
    {
        $this->om->clear();

        $fusions = $this->om->getRepository(Fusion::class)->byIsNoValid($this->getProfile(), 0);

        $count = count($fusions);
        foreach ($fusions as $key => $fusionArray) {
            $fusion = $this->om->getRepository(Fusion::class)->find($fusionArray['id']);
            $idModelKeepCal = $this->getIdModelKeepCal($fusion->getIdModelKeep(), $fusion->getIdModelDelete());
            $modelDelete = $this->om->find($this->modelConfig->getClass(), $fusion->getIdModelDelete());

            if ($modelDelete) {
                if ($modelDelete->getDedupeIsDisable()) {
                    $fusion->setIsLock(true);

                    $dedupeCode = $modelDelete->getDedupeCode() ? $modelDelete->getDedupeCode() : 'inconnu';
                    $fusion->setLockCode($dedupeCode);
                }
            }

            $exist = $this->om->getRepository(Fusion::class)->findOneBy([
                'idModelKeep' => $idModelKeepCal,
                'idModelDelete' => $modelDelete,
            ]);

            if ($exist && $idModelKeepCal !== $fusion->getIdModelKeep()) {
                $this->om->remove($fusion);
            } else {
                $fusion->setIdModelKeep($idModelKeepCal);
            }

            $this->setCalculPostDetect($count, $key + 1);

            $this->om->flush();
            $this->om->clear();
        }

        $this->setCalculPostDetect($count, $count, true);
    }

    protected function setCalculIndex(int $count, int $nb, bool $flush = false): void
    {
        $this->setCalcul('index', $count, $nb, $flush);
    }

    protected function setCalculDetect(int $count, int $nb, bool $flush = false): void
    {
        $this->setCalcul('detect', $count, $nb, $flush);
    }

    protected function setCalculPostDetect(int $count, int $nb, bool $flush = false): void
    {
        $this->setCalcul('postDetect', $count, $nb, $flush);
    }

    private function setCalcul(string $name, int $count, int $nb, bool $flush): void
    {
        if ($count > 0) {
            $percent = round($nb * 100 / $count, 2);

            if ($this->statPercent[$name] < $percent) {
                $this->statPercent[$name] = $percent;

                $this->getProfile()->{'setStatPercent' . ucfirst($name)}($percent);

                if ($flush) {
                    $this->om->flush();
                }
            }
        }
    }
}
