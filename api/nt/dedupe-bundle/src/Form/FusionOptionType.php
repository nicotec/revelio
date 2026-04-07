<?php

namespace Nicotec\DedupeBundle\Form;

use Doctrine\Persistence\ObjectManager;
use Nicotec\DedupeBundle\Mapper\FusionMapper;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Mapper\ModelConfig;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Exception;

class FusionOptionType extends AbstractType
{
    const TYPE_UPDATE = 'update';
    const TYPE_UPDATE_WITH_NULL = 'update_with_null';
    const TYPE_IGNORE = 'ignore';
    const TYPE_ADD = 'add';
    const TYPE_COLLECTION = 'collection';
    const DELETE_FINAL = '_deleteDedupe';
    const YES = 'y';
    const NO = 'n';
    const BASKET = 'b';

    private mixed $valueDefault;
    private array $choices;

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        /** @var ObjectManager $om */
        $om = $options['om'];

        /** @var ModelConfig $modelConfig */
        $modelConfig = $options['modelConfig'];

        /** @var Profile $profile */
        $profile = $options['profile'];

        $cm = $om->getClassMetadata($modelConfig->getClass());

        $builder->setRequired(false);

        foreach ($modelConfig->getFusions() as $options) {
            $c = false;
            $name = $options['name'];

            if ($cm->hasField($name)) {
                $c = $this->byType($options['type']);
            } elseif ($cm->getAssociationTargetClass($name)) {
                if ($cm->isSingleValuedAssociation($name)) {
                    $c = $this->byType('manyToOne');
                } elseif ($cm->isAssociationInverseSide($name)) {
                    $c = $this->byType('oneToMany');
                } elseif ($cm->isCollectionValuedAssociation($name)) {
                    $c = $this->byType('manyToMany');
                }
            } else {
                throw new Exception('Pas de champ avec ce nom: ' . $name);
            }

            $configs = [
                'choices' => $c->getChoices(),
                'expanded' => true,
                'multiple' => false,
                'label' => $options['label'],
            ];

            if (!isset($profile->getDataConfig()[$options['name']])) {
                $configs['data'] = $c->getValueDefault();
            }

            $builder->add($options['name'], ChoiceType::class, $configs);
        }

        $choicesDeletes = [];
        $choicesDeletes['choices.yes'] = self::YES;
        if ($modelConfig->getOptionsResolver()->getAttributeBasket()) {
            $choicesDeletes['choices.basket'] = self::BASKET;
        }

        $choicesDeletes['choices.no'] = self::NO;

        $builder->add(self::DELETE_FINAL, ChoiceType::class, [
            'choices' => $choicesDeletes,
            'expanded' => false,
            'multiple' => false,
            'label' => 'choices._deleteDedupe',
        ])
            ->add('submit', SubmitType::class, [
                'label' => 'submit',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'translation_domain' => 'dedupe',
            'modelConfig' => null,
            'profile' => null,
            'om' => null,
        ]);
    }

    public function getName(): string
    {
        return 'fusion_option';
    }

    private function byType($type = 'text'): self
    {
        $this->choices = [];
        $this->valueDefault = false;

        switch ($type) {
            case 'oneToMany':
            case 'manyToMany':
                $this->element(self::TYPE_COLLECTION);
                $this->element(self::TYPE_IGNORE);
                $this->setValueDefault(self::TYPE_COLLECTION);

                break;
            case FusionMapper::typeAdd:
                $this->element(self::TYPE_ADD);
                $this->element(self::TYPE_UPDATE);
                $this->element(self::TYPE_UPDATE_WITH_NULL);
                $this->setValueDefault(self::TYPE_ADD);

                break;
            //@todo case: manyToOne/integer/text/string/decimal/date/datetime
            default:
                $this->element(self::TYPE_UPDATE);
                $this->element(self::TYPE_UPDATE_WITH_NULL);
//                $this->element(self::TYPE_IGNORE);
                $this->setValueDefault(self::TYPE_UPDATE);

                break;
        }

        return $this;
    }

    private function element($name): void
    {
        $this->choices['choices.' . $name] = $name;
    }

    private function getChoices(): array
    {
        return $this->choices;
    }

    private function setValueDefault($name): void
    {
        $this->valueDefault = $name;
    }

    private function getValueDefault()
    {
        return $this->valueDefault;
    }
}
