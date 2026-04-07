<?php

namespace Nicotec\EmailingBundle\Form;

use Nicotec\EmailingBundle\Entity\CampaignLang;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class CampaignEmailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('fromAddress', EmailType::class, [
                'constraints' => new NotBlank(),
            ])
            ->add('fromName')
            ->add('language', TextType::class, [
                'constraints' => new Length([
                    'min' => 2,
                    'max' => 3,
                ]),
            ])
            ->add('isLanguageDefault')
            ->add('subject', TextType::class, [
                'constraints' => new NotBlank(),
            ])
            ->add('textHtml', TextType::class, [
                'constraints' => new NotBlank(),
            ])
            ->add('textPlain')
            ->add('serializeInfos')
            ->addEventListener(
                FormEvents::POST_SUBMIT,
                [$this, 'onData']
            );
    }

    public function onData(FormEvent $event)
    {
        /** @var CampaignLang $data */
        $data = $event->getData();

        if ($data->getTextHtml()) {
            $data->setTextHtml(@base64_decode($data->getTextHtml()));
        }

        if ($data->getTextPlain()) {
            $data->setTextPlain(@base64_decode($data->getTextPlain()));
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
