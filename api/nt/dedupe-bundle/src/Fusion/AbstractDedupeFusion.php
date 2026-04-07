<?php

namespace Nicotec\DedupeBundle\Fusion;

use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\Mapping\ClassMetadata;
use Exception;
use Nicotec\DedupeBundle\Form\FusionOptionType;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Nicotec\DedupeBundle\Mapper\ModelConfig;
use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Model\Traits\DedupeTrait;

abstract class AbstractDedupeFusion implements DedupeFusionInterface
{
    private ArrayCollection $dataConfig;
    private ArrayCollection $fusionAttributes;
    private string $class;
    private string $classMetadata;
    private string $attributeCreate;
    private string $attributeUpdate;
    private bool $attributeBasket = false;
    private int $nbCalculFusion = 0;

    public function __construct(protected DedupeManager $om)
    {
    }

    public function setProfile(Profile $profile): void
    {
        if (!is_array($profile->getDataConfig())) {
            throw new Exception('must be of the type array, null given');
        }

        if (count($profile->getDataConfig()) == 0) {
            throw new Exception('array vide');
        }

        $this->dataConfig = new ArrayCollection($profile->getDataConfig());
    }

    public function setFusionAttributes(ArrayCollection $fusionAttributes): void
    {
        $this->fusionAttributes = $fusionAttributes;
    }

    public function setClassAttributes($class, $attributeCreate, $attributeUpdate, $attributeBasket): self
    {
        $this->class = $class;
        $this->attributeCreate = $attributeCreate;
        $this->attributeUpdate = $attributeUpdate;
        $this->attributeBasket = $attributeBasket;

        return $this;
    }

    public function getClass(): string
    {
        return $this->class;
    }

    public function getAttributeCreate(): string
    {
        return $this->attributeCreate;
    }

    public function getAttributeUpdate(): string
    {
        return $this->attributeUpdate;
    }

    public function getModelName(): string
    {
        return lcfirst(substr(strrchr($this->class, "\\"), 1));
//      ou  return $this->class ??????
//      ou  return $this->om->getModelName($this->class); ??????
    }

//    /**
//     * @deprecated
//     * Si $options['dedupe'] = true alors on dédoublonne les OneToMany-ManyToOne
//     * join => 'xxxxxx', 'dedupe' => true
//     *
//     * @param $name
//     * @return mixed
//     * @throws Exception
//     */
//    public function getOptionJoin($name)
//    {
//        $options = $this->fusionAttributes->get($name)['options'];
//
//        if ($options['join'] && $options['dedupe'] === true) {
//            return $options['join'];
//        }
//
//        return false;
//    }

    private function isDataConfigExist(string $key): bool
    {
        return $this->dataConfig->containsKey($key);
    }

    private function getDataConfig(string $key): string
    {
        $value = $this->dataConfig->get($key);

        if (!$value) {
            throw new Exception('Manque un choix dans la configuration sur le champ: ' . $key);
        }

        return $value;
    }

    private function getDataConfigDelete(): string
    {
        return $this->getDataConfig(FusionOptionType::DELETE_FINAL);
    }

    protected function getClassMetadata(): ClassMetadata
    {
        if (!$this->classMetadata) {
            $this->classMetadata = $this->om->getClassMetadata($this->class);
        }

        return $this->classMetadata;
    }

    private function setBasket(string $model, bool $is = true): void
    {
        $attribute = 'set' . ucfirst($this->attributeBasket);

        $model->$attribute($is);
    }

    private function setUpdate(string $model, DateTime $date): void
    {
        $attribute = 'set' . ucfirst($this->attributeUpdate);

        $model->$attribute($date);
    }

    private function getUpdate($model): ?DateTimeInterface
    {
        return $this->assemblyDate($model, $this->attributeUpdate);
    }

    private function setCreate($model, DateTime $date): void
    {
        $attribute = 'set' . ucfirst($this->attributeCreate);

        $model->$attribute($date);
    }

    private function getCreate($model): ?DateTimeInterface
    {
        return $this->assemblyDate($model, $this->attributeCreate);
    }

    private function assemblyDate(string $model, string $dateAttributeName): ?DateTimeInterface
    {
        $attribute = 'get' . ucfirst($dateAttributeName);

        if (!method_exists($model, $attribute)) {
            throw new Exception('invalid attribute ' . $attribute . ' to ' . get_class($model));
        }

        $date = $model->$attribute();

        if (!$date instanceof DateTime) {
            throw new Exception('invalid datetime ' . $attribute . ' to ' . get_class($model) . ' : ' . $model->getId());
        }

        return $date;
    }

    public function executeFusion(Profile $profile, ModelConfig $modelConfig, array $results): void
    {
        $fusionRep = $this->om->getRepository(Fusion::class);

        $or = $modelConfig->getOptionsResolver();

        $this->setProfile($profile);
        $this->setFusionAttributes($modelConfig->getFusions());
        $this->setClassAttributes($or->getClass(), $or->getAttributeCreate(), $or->getAttributeUpdate(), $or->getAttributeBasket());

        $this->repairDate();

        /** @var Fusion $f */
        $a = 0;
        foreach ($results as $fusions) {
//            echo '<br><br><br><br>ETAPE 1:------------------------------------------------';
            //préparation d'une famille de models à fusionner
            $models = [];
            foreach ($fusions as $fusion) {
                /** @var DedupeTrait $modelFusion */
                $modelFusion = $this->om->find($this->class, $fusion['idModelDelete']);

                if ($modelFusion) {
                    if ($modelFusion->getDedupeIsDisable()) {
                        continue;
                    }

                    $date = $this->getUpdate($modelFusion)->format('YmdHis');

                    //si des models ont exactement la même date, on ajoute une seconde.
                    dateExist:
                    if (isset($models[$date])) {
                        $date++;

                        goto dateExist;
                    }

                    $models[$date] = $modelFusion;
                }

                if (isset($fusion['fusionId'])) {
                    $f = $fusionRep->find($fusion['fusionId']);

                    if ($f) {
//                        echo '--remove > fusionId: ' . $fusion['fusionId'];
                        $f->setIsFusionDelete(true); //@deprecated ou pour FoyerDetection
                        $this->om->remove($f);
                    }
                }
            }

            if (count($models) < 2) {
                continue;
            }

//            echo '<hr>';
//            foreach ($models as $date => $val) {
//                echo '<br>$date: ' . $date . ' (' . $val->getId() . ')';
//            }

            krsort($models);

//            echo '<hr>';
//            foreach ($models as $date => $val) {
//                echo '<br>$date: ' . $date . ' (' . $val->getId() . ')';
//            }

//            echo '<hr>';
            $modelFinals = new ArrayCollection($models);
//            echo '<br>$modelFinals count: ' . $modelFinals->count();

            $modelKeep = $modelFinals->first();
            $modelFinals->removeElement($modelKeep);

//            echo '<br><b style="color: #aa0000">$modelKeep</b>: ' . $modelKeep->getId();

            $dateCreateFinal = $this->getCreate($modelFinals->last());
            $dateUpdateFinal = $this->getUpdate($modelKeep);

//            echo '<hr>';
            foreach ($modelFinals as $modelDelete) {
//                echo '<br><b>$modelFinal:</b> ' . $modelDelete->getId() . '--' . $modelDelete->getUpdated()->format('Y-m-d H:i:s');
                if (get_class($modelKeep) !== get_class($modelDelete)) {
                    throw new Exception('error because identical classes : ' . get_class($modelKeep));
                }

                $modelCreate = $this->getCreate($modelDelete);
                $modelUpdate = $this->getUpdate($modelDelete);

                if ('-' === date_diff($dateCreateFinal, $modelCreate)->format('%R cccc')) {
                    $dateCreateFinal = $modelCreate;
                }

                if ('+' === date_diff($dateUpdateFinal, $modelUpdate)->format('%R')) {
                    $dateUpdateFinal = $modelUpdate;
                }
            }

            if ($dateCreateFinal instanceof DateTime) {
                $this->setCreate($modelKeep, $dateCreateFinal);
            }

            if ($dateUpdateFinal instanceof DateTime) {
                $this->setUpdate($modelKeep, $dateUpdateFinal);
            }

            foreach ($modelFinals as $modelDelete) {
                $this->toCompress($modelKeep, $modelDelete);

                if ($this->getDataConfigDelete() == FusionOptionType::YES) {
//                    echo '--remove > $modelFinal: ' . $modelDelete->getId();
                    $this->om->remove($modelDelete);

                    /**
                     * remplacement du modelKeep qui va être supprimé
                     * par celui trouver lors de la fusion
                     */
                    $modelKeepDeletes = $fusionRep->findBy([
                        'idModelKeep' => $modelDelete->getId(),
                    ]);

                    foreach ($modelKeepDeletes as $modelKeepDelete) {
//                        echo '<br>--REPLACE: ' . $modelKeepDelete->getId() . ' | ' . $modelKeepDelete->getIdModelKeep() . '>>' . $modelKeep->getId();
                        $modelKeepDelete->setIdModelKeep($modelKeep->getId());
                    }
                } elseif ($this->getDataConfigDelete() == FusionOptionType::BASKET) { //@todo
//                    echo '<br>--setBasket > $modelFinal' . $modelDelete->getId();
                    $this->setBasket($modelDelete, true);
                }
            }

            $this->setCalculFusion($profile, count($results), $a++);

            $this->om->flush();
            $this->om->clear();

            unset($models);
            unset($modelFinals);
        }
    }

    protected function toCompressDoctrineDefault($modelKeep, $modelDelete): void
    {
        $cm = $this->getClassMetadata();

        foreach ($cm->getFieldNames() as $fieldName) {
            if ($fieldName === $cm->getIdentifier()[0]) {
                continue;
            }

            if (!$this->isDataConfigExist($fieldName)) {
                continue;
            }

            $type = $cm->getTypeOfField($fieldName);
            $name = ucfirst($fieldName);
            $method = $this->getDataConfig($fieldName);

            if (method_exists($modelDelete, 'get' . $name) === false
                || method_exists($modelDelete, 'set' . $name) === false
                || method_exists($modelKeep, 'get' . $name) === false
                || method_exists($modelKeep, 'set' . $name) === false
            ) {
                continue;
            }

//            echo '<br>**B*****$fieldName: ' . $fieldName . '--' . $method . '--' . $type;
            try {
                $filterModel = function ($model) use ($cm, $fieldName, $name, $type) {
                    $get = $model->{'get' . $name}();

                    if (!is_object($get) && $type !== 'boolean') {
                        if (strlen(trim($get)) === 0 &&
                            strlen($get) > 0
                        ) {
                            $model->{'set' . $name}('');
                        } else {
                            if (!$get && $cm->isNullable($fieldName)) {
                                $model->{'set' . $name}(null);
                            } else {
                                $model->{'set' . $name}(trim($get));
                            }
                        }
                    }
                };

                $filterModel($modelDelete);
                $filterModel($modelKeep);

                if ($method === FusionOptionType::TYPE_UPDATE) {
                    if ($type === 'boolean') {
                        if ($modelKeep->{'get' . $name}() === null && $modelDelete->{'get' . $name}() !== null) {
                            $modelKeep->{'set' . $name}($modelDelete->{'get' . $name}());
                        }
                    } elseif ($type === 'datetime' || $type === 'date') {
                        if ($modelDelete->{'get' . $name}() instanceof DateTime) {
                            $modelKeep->{'set' . $name}($modelDelete->{'get' . $name}());
                        } else {
                            $modelKeep->{'set' . $name}(null);
                        }
                    } else {
                        if (!$modelKeep->{'get' . $name}() && $modelDelete->{'get' . $name}()) {
                            $modelKeep->{'set' . $name}($modelDelete->{'get' . $name}());
                        }
                    }
                } elseif ($method === FusionOptionType::TYPE_ADD) {
                    $sum = (int)trim($modelKeep->{'get' . $name}()) + (int)$modelDelete->{'get' . $name}();
//                    echo('<br>$sum ' . $sum . '/' . $modelFirst->{'get' . $name}() . '/' . $modelLastGet);
                    $modelKeep->{'set' . $name}($sum);
                }
            } catch (Exception $exc) {
                continue;
            }
        }

        foreach ($cm->getAssociationNames() as $fieldName) {
//            $type = $cm->getTypeOfField($fieldName);

            $name = ucfirst($fieldName);
            $method = $this->getDataConfig($fieldName);
//            echo '<br>getAssociationNames - $fieldName: ' . $fieldName . '--' . $method;

            $modelDeleteGet = $modelDelete->{'get' . $name}();

            if ($cm->getAssociationTargetClass($fieldName)) {
                //manyToOne
                if ($cm->isSingleValuedAssociation($fieldName)) {
//                    echo('<br>manyToOne: ' . $name);

                    if ($method === FusionOptionType::TYPE_UPDATE) {
                        if (!$modelKeep->{'get' . $name}()) {
                            $modelKeep->{'set' . $name}($modelDeleteGet);
                        }
                    }
                } elseif ($cm->isAssociationInverseSide($fieldName)) {
//                    echo('<br>oneToMany: ' . $name);

                    if ($method === FusionOptionType::TYPE_COLLECTION) {
//                        echo '<hr><br>' . $fieldName . '-' . count($modelLastGet);
                        foreach ($modelDeleteGet as $modelMany) {
//                            echo '<br>$modelMany: ' . $modelMany->getId() . '(get' . $name . ')';

                            $join = false;
                            if (isset($this->fusionAttributes->get($fieldName)['options']['dedupe_model'])) {
                                $join = $this->fusionAttributes->get($fieldName)['options']['dedupe_model'];
                            }

                            if ($join) {
                                $exist = $this->om->getRepository($cm->getAssociationTargetClass($fieldName))->findOneBy([
                                    $this->getModelName() => $modelKeep,
                                    $join => $modelMany->{'get' . ucfirst($join)}(),
                                ]);

                                if ($exist) {
                                    $this->om->remove($exist);
                                }
                            }

                            $modelMany->{'set' . ucfirst($this->getModelName())}($modelKeep);
                        }
                    }
                } elseif ($cm->isCollectionValuedAssociation($fieldName)) {
                    //@todo manyToMany sur dedupe
                    echo('<br>manyToMany non pris en charge -> le faire: ' . $name);
                    continue;
                }
            }
        }
    }

    public function setCalculFusion(Profile $profile, $count, $nb): void
    {
        $percent = round($nb * 100 / $count, 2);

        if ($this->nbCalculFusion < $percent) {
            $this->nbCalculFusion = $percent;

            $profile->setStatPercentFusion($percent);

            $this->om->flush();
        }
    }
}
