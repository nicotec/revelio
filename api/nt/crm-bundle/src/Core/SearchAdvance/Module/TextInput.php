<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance\Module;

use Nicotec\CrmBundle\Core\SearchAdvance\InterInput;

class TextInput extends InterInput
{
    public function orm(): void
    {
        $expr = $this->getExpr();

        $a = 0;
        $orX = null;

        foreach ($this->getFieldsParams() as $params) {
            $value = $params['value'];

            if (strlen($value) > 3) {
                if ($a++ === 0) {
                    $orX = $expr->orX();
                }

                $orX->add($expr->like($this->getAlias() . '.' . $this->getFieldName(),
                    $expr->literal('%' . $value . '%')));
            }
        }

        if ($a > 0) {
            $this->getQB()->andWhere($orX);
        }
    }
}
