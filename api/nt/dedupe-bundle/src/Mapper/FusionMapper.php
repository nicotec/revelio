<?php

namespace Nicotec\DedupeBundle\Mapper;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\Mapping\ClassMetadata;
use Exception;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Symfony\Contracts\Translation\TranslatorInterface;

class FusionMapper
{
    const typeAdd = 'add';
    const typeCollection = 'collection';

    private ClassMetadata $cm;
    private ArrayCollection $attributes;

    public function __construct(DedupeManager $om,
                                string $class,
                                private TranslatorInterface $translator,
                                private string $domain,
                                private string $locale)
    {
        $this->cm = $om->getClassMetadata($class);
        $this->attributes = new ArrayCollection();
    }

    public function initialize()
    {
        foreach ($this->cm->getFieldNames() as $fieldName) {
            if ($fieldName === $this->cm->getIdentifier()[0]) {
                continue;
            }

//            /**
//             * @todo a enlevé car les entités sont incorrectes
//             * insti.typeActionnaireId ne doit pas existé
//             * seul insti.typeActionnaie doit existé
//             */
//            if (substr($fieldName, -2) === 'Id') {
//                continue;
//            }

            $type = $this->cm->getTypeOfField($fieldName);

//            echo '<br>***********' . $fieldName . '--' . $type;
            $this->add($fieldName, $type);
        }

        foreach ($this->cm->getAssociationNames() as $fieldName) {
            if ($this->cm->getAssociationTargetClass($fieldName)) {
                if ($this->cm->isSingleValuedAssociation($fieldName)) {
                    $this->add($fieldName);
                } elseif ($this->cm->isAssociationInverseSide($fieldName)) {
                    $this->add($fieldName, self::typeCollection);
                } elseif ($this->cm->isCollectionValuedAssociation($fieldName)) {
                    //@todo manyToMany
                }
            }
        }
    }

    public function add($name, $type = false, array $options = []): self
    {
        if (!$this->attributes->containsKey($name)) {
            $typeDefault = $this->cm->getTypeOfField($name);

            if ($typeDefault) {
                if ($type == self::typeAdd && false === array_search($typeDefault, ['integer', 'float', 'decimal'])) {
                    throw new Exception('Champ "' . $name . '" incompatible avec type "' . $type . '": ' . $typeDefault);
                }
            }

            if ($this->cm->hasField($name)) {
                if ($type === self::typeCollection) {
                    throw new Exception('Champ simple "' . $name . '" incompatible avec type "' . $type);
                }
            } else {
                if ($this->cm->getAssociationTargetClass($name)) {
                    if ($type && $type !== self::typeCollection) {
                        throw new Exception('Champ collection "' . $name . '" obligatoire ou null "' . $type);
                    }
                }
            }

            //collection
            if ($type !== self::typeCollection && isset($options['dedupe_model'])) {
                throw new Exception('Champ collection "' . $name . '": Option uniquement disponible avec le type collection');
            }

//            if ($type == self::typeCollection) {
//                if (!isset($options['join']) || !isset($options['dedupe'])) {
//                    throw new Exception('Champ collection "' . $name . '": Option "join (model name)" et "dedupe (boolean)" obligatoire avec le type collection');
//                }
//
//                if (!$options['join'] && $options['dedupe'] === true) {
//                    throw new Exception('Champ collection "' . $name . '": Option "join (model name)" obligatoire si "dedupe (boolean)" = true');
//                }
//            }

            $options['type'] = $type;
            $options['name'] = $name;
            $options['options'] = $options;

            $label = $this->translator->trans($name, [], $this->domain, $this->locale);

            if ($type !== false) {
                $label .= ' (' . $type . ')';
            }

            $options['label'] = $label;

            $this->attributes->set($name, $options);
        }

        return $this;
    }

    public function getAttributes(): ArrayCollection
    {
        return $this->attributes;
    }
}
