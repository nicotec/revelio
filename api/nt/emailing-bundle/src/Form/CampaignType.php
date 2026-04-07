<?php

namespace Nicotec\EmailingBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class CampaignType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('slug', TextType::class, [
                'constraints' => [
                    new NotBlank(),
                    new Length([
                        'min' => 10,
                        'max' => 45,
                    ]),
                ],
            ])
            ->add('category')
            ->add('fromAddressDefault', EmailType::class)
            ->add('fromNameDefault')
            ->add('serializeInfos')
            ->add('mailFrom')
            ->add('dateSend', DateTimeType::class, [
                'widget'      => 'single_text',
                'date_format' => 'YYYYMMDDHHMMSS',
            ])
            ->addEventListener(
                FormEvents::PRE_SUBMIT,
                [$this, 'onPreSubmit']
            );
    }

    public function onPreSubmit(FormEvent $event)
    {
        $data = $event->getData();
        $model = $event->getForm()->getData();

        if ($model->getSlug()) {
            $data['slug'] = $model->getSlug();
        }

        $event->setData($data);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'translation_domain' => 'emailing_server',
            'csrf_protection'    => false,
            'allow_extra_fields' => true,
        ]);
    }
}
