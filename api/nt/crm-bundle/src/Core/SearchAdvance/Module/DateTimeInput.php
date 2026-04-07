<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance\Module;

use Nicotec\CrmBundle\Core\SearchAdvance\InterInput;

class DateTimeInput extends InterInput
{
    const KEYNOTES = 'dates';

    public function orm(): void
    {
        $qb = $this->getQB();
        $expr = $this->getExpr();

        $a = 0;
        $orX = null;
        foreach ($this->getFieldParam(self::KEYNOTES) as $key => $params) {
            $name = $params['name'];

            if (strlen($name) > 3) {
                if ($a++ === 0) {
                    $orX = $expr->orX();
                }

                $orX->add($expr->like($this->getAlias() . '.' . $this->getFieldName(),
                    $expr->literal($params['name'])));
            }
        }

        if ($a > 0) {
            $qb->andWhere($orX);
        }
    }
}
