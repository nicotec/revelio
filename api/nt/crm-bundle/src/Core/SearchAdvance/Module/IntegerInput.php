<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance\Module;

use Nicotec\CrmBundle\Core\SearchAdvance\InterInput;

class IntegerInput extends InterInput
{
    const KEYNOTES = 'nums';
    const EQUAL = 'equal';
    const INFERIOR = 'inferior';
    const INFERIOR_OR_EQUAL = 'inferior_e';
    const SUPERIOR = 'superior';
    const SUPERIOR_OR_EQUAL = 'superior_e';
    const INTERVAL = 'interval';

    public function orm(): void
    {
        $qb = $this->getQB();

        $a = 0;
        $orX = null;

        foreach ($this->getFieldParam(self::KEYNOTES) as $key => $params) {
            if ($a++ === 0) {
                $orX = $this->getExpr()->orX();
            }

            switch ($params['type']) {
                case self::EQUAL:
                    $orX->add($this->getAlias() . '.' . $this->getFieldName() . ' = :num1_' . $key);
                    break;
                case self::SUPERIOR:
                    $orX->add($this->getAlias() . '.' . $this->getFieldName() . ' > :num1_' . $key);
                    break;
                case self::SUPERIOR_OR_EQUAL:
                    $orX->add($this->getAlias() . '.' . $this->getFieldName() . ' >= :num1_' . $key);
                    break;
                case self::INFERIOR:
                    $orX->add($this->getAlias() . '.' . $this->getFieldName() . ' < :num1_' . $key);
                    break;
                case self::INFERIOR_OR_EQUAL:
                    $orX->add($this->getAlias() . '.' . $this->getFieldName() . ' <= :num1_' . $key);
                    break;
                case self::INTERVAL:
                    $orX->add('('
                        . $this->getAlias() . '.' . $this->getFieldName() . ' >=  :num1_' . $key
                        . ' AND ' . $this->getAlias() . '.' . $this->getFieldName() . ' <= :num2_' . $key
                        . ')');
                    $qb->setParameter('num2_' . $key, $params['num2']);
                    break;
            }

            $qb->setParameter('num1_' . $key, $params['num1']);
        }

        if ($a > 0) {
            $qb->andWhere($orX);
        }
    }
}
