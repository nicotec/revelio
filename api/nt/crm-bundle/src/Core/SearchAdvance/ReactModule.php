<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance;

use Nicotec\CrmBundle\Core\SearchAdvance\Module as Module;

class ReactModule
{
    const StringInput = 'StringInput';
    const TextInput = 'TextInput';
    const BooleanInput = 'BooleanInput';
    const IntegerInput = 'IntegerInput';
    const DatetimeInput = 'DatetimeInput';
    const LocationInput = 'LocationInput';
    const UndefinedField = 'UndefinedField';

    public function __construct(private Module\TextInput      $textInput,
                                private Module\IntegerInput   $integerInput,
                                private Module\UndefinedInput $undefinedInput
    )
    {
    }

    public function getInputByName(string $name): ?InterInput
    {
        $inputName = lcfirst($name) . 'Input';

        if (isset($this->{$inputName})) {
            return $this->{$inputName};
        }

//        throw new \Exception('Error input does not exist: ' . $name);
        return null;
    }
}
