<?php

namespace Nicotec\ShareholderBundle\Dedupe;

use Doctrine\ORM\EntityManager;
use Nicotec\DedupeBundle\Calculation\AssemblyResult;
use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Services\DedupeLocale;
use Nicotec\ShareholderBundle\Entity\Shareholder;
use Pagerfanta\Pagerfanta;

abstract class AbstractFamilyDetection
{
    private AssemblyResult $ar;

    public function __construct(private readonly DedupeLocale $dedupeLocale)
    {
    }

    public function getDedupeLocale(): DedupeLocale
    {
        return $this->dedupeLocale;
    }

    public function getModelName(): string
    {
        return static::MODEL;
    }

    public function getTemplateName(): string
    {
        return static::TEMPLATE;
    }

    public function getQueryName(): string
    {
        return static::QUERY;
    }

    public function getProfileName(): string
    {
        return static::PROFILE;
    }

    public function getProfile(): Profile
    {
        $profile = $this->dedupeLocale->getProfileBy(
            static::MODEL,
            static::QUERY,
            static::PROFILE,
            null,
            false,
            null,
            false,
            false
        );

        return $profile;
    }

    public function getResults(?int $percentMin = 100): AssemblyResult
    {
        $this->ar = $this->dedupeLocale->getAssemblyResult($this->getProfile()->getId())->findFusionsByIsNoValid($percentMin);

        return $this->ar;
    }

    public function getPager(int $page, int $maxPerPage): Pagerfanta
    {
        return $this->ar->getPager($page, $maxPerPage);
    }

    public function movementAll(string $type, int $percentMin): void
    {
        $this->dedupeLocale->movement($this->getProfile()->getId(), $type, $this->getResults($percentMin)->getFusionIds());
    }

    public function movement(string $type, array $keysFusions = []): void
    {
        if ($keysFusions) {
            $this->dedupeLocale->movement($this->getProfile()->getId(), $type, array_keys($keysFusions), true);
        }
    }

    public function movementReset(): void
    {
        $this->dedupeLocale->movementAllReset($this->getProfile()->getId());
    }

    public function removeProfile(): void
    {
        $this->dedupeLocale->removeProfileById($this->getProfile()->getId());
    }

    public function association(): void
    {
        $om = $this->dedupeLocale->getObjectManager();

        //ini
        $foyerA = 1;
        $foyerB = 2;

        $or = $this->dedupeLocale->getModelConfig(static::MODEL)->getOptionsResolver();
        $as = $this->dedupeLocale->getAssemblyResult($this->getProfile()->getId());

        $fusions = $as->findFusionsByIsValid()->getArrayFusions();

        $a = 0;
        $models = [];
        $fusionDeletes = [];
        foreach ($fusions as $key => $fusionArray) {
            $a++;

            /** @var Shareholder $modelKeep */
            $modelKeep = $om->find($or->getClass(), $fusionArray['idModelKeep']);
            /** @var Shareholder $modelDelete */
            $modelDelete = $om->find($or->getClass(), $fusionArray['idModelDelete']);

            $identifiantFoyer = function ($model) {
                $str = strtolower(str_replace([' ', '\'', '"', '-', '_'], '',
                    $model->{'get' . ucfirst(static::ATTRIBUT_FIRST_NAME)}()
                    . '-' . $model->{'get' . ucfirst(static::ATTRIBUT_ADDRESS)}()
                    . '-' . $model->{'get' . ucfirst(static::ATTRIBUT_ZIPCODE)}()
                ));

                $str = htmlentities($str, ENT_NOQUOTES, 'utf-8');
                $str = preg_replace('#&([A-za-z])(?:acute|cedil|caron|circ|grave|orn|ring|slash|th|tilde|uml);#', '\1', $str);
                $str = preg_replace('#&([A-za-z]{2})(?:lig);#', '\1', $str);
                $str = preg_replace('#&[^;]+;#', '', $str);

                return $str;
            };

            if ($modelDelete
                && $modelKeep
                && strcasecmp((string)$identifiantFoyer($modelKeep), (string)$identifiantFoyer($modelDelete)) == 0
            ) {
                $modelKeep->setNbActionTotal();
                $modelDelete->setNbActionTotal();

                $keyModelText = $identifiantFoyer($modelKeep);

                $models[$keyModelText][$modelKeep->getId()] = $modelKeep->getNbActionTotal();
                $models[$keyModelText][$modelDelete->getId()] = $modelDelete->getNbActionTotal();

                $modelKeep->setIdentifiantFoyer($keyModelText);
                $modelDelete->setIdentifiantFoyer($keyModelText);

                //delete
                $fusionDeletes[$keyModelText][] = $fusionArray['id'];
            } else {
                unset($fusions[$key]);

                $fusion = $as->getRepositoryFusion()->find($fusionArray['id']);

                $om->remove($fusion);
            }

            if ($a > 500) {
                $a = 0;
                $om->flush();
                $om->clear(Shareholder::class);
            }
        }

        $om->flush();

        foreach ($models as $keyModelText => $elements) {
            $a++;
            //minimum 2 par foyer
            if (count($models[$keyModelText]) < 2) {
                unset($models[$keyModelText]);
                continue;
            }

            //somme d'actions du foyer
            $nbActionTotalFoyer = 0;
            $sumMax = 0;
            $idSumMax = 0;
            foreach ($elements as $id => $sum) {
                $nbActionTotalFoyer += $sum;

                //foyer principal avec le plus d'actions
                if ($sum >= $sumMax) {
                    $sumMax = $sum;
                    $idSumMax = $id;
                }
            }

            //implémentation des foyers
            foreach ($elements as $id => $sum) {
                /** @var Shareholder $modelFoyer */
                $modelFoyer = $om->find($or->getClass(), $id);

                if ((int)$id === (int)$idSumMax) {
                    $modelFoyer->setFoyer($foyerA);
                } else {
                    $modelFoyer->setFoyer($foyerB);
                }

                $modelFoyer->setNbActionFoyer($nbActionTotalFoyer);

                if ($a > 500) {
                    $a = 0;
                    $om->flush();
                    $om->clear(Shareholder::class);
                }
            }

            $om->flush();

            foreach ($fusionDeletes[$keyModelText] as $fusionDeleteId) {
                $a++;
                $fusionDelete = $om->find(Fusion::class, $fusionDeleteId);

                $om->remove($fusionDelete);

                if ($a > 500) {
                    $a = 0;
                    $om->flush();
                    $om->clear(Shareholder::class);
                }
            }

            $om->flush();
        }
    }

    /**
     * A éxécuter lors d'une nouvelle intégration
     */
    public function reset(): void
    {
        $modelConfig = $this->dedupeLocale->getModelConfig(static::MODEL);
        $or = $modelConfig->getOptionsResolver();
        /** @var EntityManager $om */
        $om = $this->dedupeLocale->getObjectManager();

        $qb = $om->getRepository($or->getClass())->createQueryBuilder('a');
        $qb->update()
            ->set('a.foyer', 'NULL')
            ->set('a.identifiantFoyer', 'NULL')
            ->set('a.nbActionFoyer', 0)
            ->set('a.dedupeIsDisable', 'false')
            ->set('a.dedupeCode', 'false')
            ->getQuery()
            ->execute();
    }
}
