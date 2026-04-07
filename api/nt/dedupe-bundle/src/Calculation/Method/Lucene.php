<?php

namespace Nicotec\DedupeBundle\Calculation\Method;

class Lucene extends AbstractCalculation
{
    public function addAutoSimilars(): void
    {
        ini_set('memory_limit', '6000M');

        $attributsConcat = function (array $entity, array $attributs = []) {
            $result = '';

            foreach ($attributs as $key => $attribut) {
                if ($key !== 0) {
                    $result .= '|';
                }

                $result .= $entity[$attribut];
            }

            return iconv('UTF-8', 'ASCII//TRANSLIT', str_replace([' ', '-', '\''], '', $result));
        };

        $indexation = [];
        foreach ($this->getArrayResult() as $entity) {
            $token1 = $attributsConcat($entity, $this->firstAttributes);
            $token2 = $attributsConcat($entity, $this->lastAttributes);

            if (strlen($token1) === (count($this->firstAttributes) - 1)
                || strlen($token2) === (count($this->lastAttributes) - 1)) {
                continue;
            }

            $indexation[$token1][$token2][] = $entity['id'];
        }

        $a = 0;
        foreach ($indexation as $token1 => $token2s) {
            foreach ($token2s as $token2 => $ids) {
                $firstId = null;
                foreach ($ids as $id) {
                    if (!$firstId) {
                        $firstId = $id;
                    } else {
//                        echo '<br>' . $firstId . '/' . $id;
//                        echo ' | $token1: ' . $token1 . ' | $token2: ' . $token2;
//                        echo '<hr>';

                        $a++;
                        $refObjA = $this->om->getRepository($this->modelConfig->getClass())->find($firstId);
                        $refObjB = $this->om->getRepository($this->modelConfig->getClass())->find($id);

                        $this->addSimilar($refObjA, $refObjB);
                    }

                    if ($a > 100) {
                        $this->om->clear();
                    }
                }
            }
        }
    }
}
