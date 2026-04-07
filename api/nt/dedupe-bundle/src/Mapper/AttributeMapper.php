<?php

namespace Nicotec\DedupeBundle\Mapper;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\Mapping\ClassMetadata;
use Exception;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Symfony\Contracts\Translation\TranslatorInterface;

class AttributeMapper
{
    const typeText = 'text';
    const typeEmail = 'email';
    const typeNumber = 'number';

    private ClassMetadata $cm;
    private array $attributes = [];
    private ?ArrayCollection $finalAttributes = null;

    public function __construct(DedupeManager $om,
                                string $class,
                                private TranslatorInterface $translator,
                                private string $domain,
                                private string $locale
    )
    {
        $this->cm = $om->getClassMetadata($class);
    }

    public function add(string $name, ?string $type = null, array $options = []): self
    {
        if (!$type) {
            $type = self::typeText;
        }

        if (!$this->cm->hasField($name) && !$this->cm->hasAssociation($name)) {

            throw new Exception('Champ inconnu: ' . $name . ' / ' . $this->cm->getName() . ' => ' . implode(', ', $this->cm->getFieldNames()));
        }

        $this->attributes[$name] = [
            'type'    => $type,
            'options' => $options,
        ];

        return $this;
    }

    public function getAttributes(): ArrayCollection
    {
        if (!$this->finalAttributes) {
            $this->finalAttributes = new ArrayCollection();

            foreach ($this->attributes as $name => $att) {
                $options = $att['options'];

                $coefficient = 1;
                if (isset($options['coefficient'])) {
                    $coefficient = $options['coefficient'];
                }

                $isRequired = false;
                if (isset($options['required'])) {
                    $isRequired = $options['required'];
                }

                if (!is_numeric($coefficient)) {
                    throw new Exception('$coefficient is not float');
                }

                if (!is_bool($isRequired)) {
                    throw new Exception('$isRequired is not boolean');
                }

                $label = $name;
                if (isset($options['label'])) {
                    $label = $options['label'];
                }

                $label = $this->translator->trans($label, [], $this->domain, $this->locale);

                $attribute = new Attribute();
                $attribute->setName($name);
                $attribute->setType($att['type']);
                $attribute->setLabel($label);
                $attribute->setCoefficient($coefficient);
                $attribute->setIsRequired($isRequired);

                $this->finalAttributes->set($name, $attribute);
            }
        }

        return $this->finalAttributes;
    }
}
