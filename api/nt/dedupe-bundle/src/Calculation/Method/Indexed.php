<?php

namespace Nicotec\DedupeBundle\Calculation\Method;

use Nicotec\DedupeBundle\Mapper\Attribute;
use Nicotec\DedupeBundle\Util\Normalize;

class Indexed extends AbstractCalculation
{
    private function getNormalizeToArray($result, array $attributes): ?array
    {
        $rqa = false;
        $edits = [];
        $vcs = [];
        foreach ($attributes as $attribute) {
            if (is_object($result)) {
                if (is_object($result->{'get' . ucfirst($attribute)}())) {
                    $data = $result->{'get' . ucfirst($attribute)}()->getId();
                } else {
                    $data = $result->{'get' . ucfirst($attribute)}();
                }
            } else {
                $data = $result[$attribute];
            }

            $text = Normalize::allTolower($data);

            if (!$text && $this->getAttribute($attribute)->getIsRequired()) {
                return null;
            }

            $rqa .= $text;

            $edits[$attribute] = [
                'text' => $text,
                'attr' => $this->getAttribute($attribute),
            ];
        }

        if (!$rqa) {
            return null;
        }

        $vcs['text'] = $rqa;
        $vcs['edits'] = $edits;

        return $vcs;
    }

    /**
     * @param $result
     * @param array $attributes
     * @return array|bool
     */
    private function getNormalizeToString($result, array $attributes): ?array
    {
        $rqa = false;
        foreach ($attributes as $attribute) {
            if (is_object($result)) {
                if (is_object($result->{'get' . ucfirst($attribute)}())) {
                    $data = $result->{'get' . ucfirst($attribute)}()->getId();
                } else {
                    $data = $result->{'get' . ucfirst($attribute)}();
                }
            } else {
                $data = $result[$attribute];
            }

            $text = Normalize::allTolower($data);

            if (!$text && $this->getAttribute($attribute)->getIsRequired()) {
                return null;
            }

            $rqa .= $text;
        }

        return $rqa;
    }

    public function getReferences($index = false): array
    {
        if ($index) {
            if (!isset($this->references[$index])) {
                return [];
            }

            return $this->references[$index];
        }

        return $this->references;
    }

    public function addAutoSimilars(): void
    {
//        $this->percentSimilar = 90;
        // pour ~ 3.0 millions (1 go par million)
        ini_set('memory_limit', '6000M');
        set_time_limit(0);

        $profile = $this->getProfile();
        $attributeUpdate = $this->modelConfig->getOptionsResolver()->getAttributeUpdate();

        $this->getStopwatch()->start('build');

        //resultat de la requête
        $queryResults = $this->getArrayResult();

        $referenceByTexts = [];
        $count = count($queryResults);
        foreach ($queryResults as $key => $result) {
            $nts = $this->getNormalizeToString($result, $this->firstAttributes);

            if ($nts) {
                $referenceByTexts[$nts][] = $result['id'];
            }

            if ($key % 1000) {
                $this->setCalculIndex($count, $key, true);
            }
        }

        $this->setCalculIndex($count, $count, true);

        $profile->setTimeReference($this->getStopwatch()->lap('build')->getDuration());

        $a = 0;
        foreach ($referenceByTexts as $references) {
            $duplicates = [];
            $similarOks = [];

            foreach ($references as $refAId) {
                $refObjA = $this->om->find($this->modelConfig->getClass(), $refAId);

                if (!$refObjA) {
                    continue;
                }

                $refObjANorms = $this->getNormalizeToArray($refObjA, $this->lastAttributes);

                if (!$refObjANorms) {
                    continue;
                }

                foreach ($references as $refBId) {
                    //si trop de correspondances à 100%
                    if ((isset($similarOks[$refAId]) && $similarOks[$refAId] > 10)
                        || (isset($similarOks[$refBId]) && $similarOks[$refBId] > 10)) {
                        continue;
                    }

                    //si identiques
                    if ($refAId == $refBId) {
                        continue;
                    }

                    //si déjà confrontées
                    $duplicate = $refAId > $refBId ? $refAId . '-' . $refBId : $refBId . '-' . $refAId;

                    if (isset($duplicates[$duplicate])) {
                        continue;
                    }

                    $refObjB = $this->om->find($this->modelConfig->getClass(), $refBId);

                    if (!$refObjB) {
                        continue;
                    }

                    //si keep (A) et plus vieux que delete (B)
                    if ($refObjA->{'get' . ucfirst($attributeUpdate)}() < $refObjB->{'get' . ucfirst($attributeUpdate)}()
                        || (
                            $refObjA->{'get' . ucfirst($attributeUpdate)}() == $refObjB->{'get' . ucfirst($attributeUpdate)}()
                            && $refObjA->getId() < $refObjB->getId()
                        )
                    ) {
                        continue;
                    }

                    //duplicate
                    $duplicates[$duplicate] = true;

                    $refObjBNorms = $this->getNormalizeToArray($refObjB, $this->lastAttributes);

                    if (!$refObjBNorms) {
                        continue;
                    }

                    $coeffTotal = 0;
                    $pe = 0;
                    $isRequiredError = false;
                    foreach ($refObjBNorms['edits'] as $attrName => $refObjBEdit) {
                        if (!isset($refObjANorms['edits'][$attrName]['text'])) {
                            continue;
                        }

                        /** @var Attribute $attr */
                        $attr = $refObjBEdit['attr'];

                        if ($attr->getIsRequired() && !$refObjBEdit['text']) {
                            $isRequiredError = true;

                            break;
                        }

                        if (!$refObjANorms['edits'][$attrName]['text'] && !$refObjBEdit['text']) {
                            $percent = 100;
                        } else {
                            similar_text($refObjANorms['edits'][$attrName]['text'], $refObjBEdit['text'], $percent);
                        }

//                        echo '<br>++++' . $percent . '--' . $attrName . ': ' . $refObjANorms['edits'][$attrName]['text'] . '/' . $refObjBEdit['text'];

                        $coeffTotal += $attr->getCoefficient();
                        $pe += $attr->getCoefficient() * $percent;
                    }

                    if ($isRequiredError) {
                        $percent = 0;
                    } else {
                        $percent = $pe / $coeffTotal;
                    }

                    if ($percent >= $this->percentResultAuthorize) {
                        $this->addSimilar($refObjA, $refObjB, $percent);

                        if ((int)$percent === 100) {
                            $similarOks[$refAId] = !isset($similarOks[$refAId]) ? 1 : $similarOks[$refAId] + 1;
                            $similarOks[$refBId] = !isset($similarOks[$refBId]) ? 1 : $similarOks[$refBId] + 1;
                        }
                    }
                }
            }

            $this->setCalculDetect(count($referenceByTexts), $a++);

            $this->om->flush();
            $this->om->clear();
        }

        $profile = $this->getProfile();

        $stop = $this->getStopwatch()->stop('build');
        $profile->setTimeResult($stop->getDuration());
        $profile->setMemoryUsage($stop->getMemory());

        $this->setCalculDetect(count($referenceByTexts), $a++);

        $this->om->flush();
        $this->om->clear();
    }
}
