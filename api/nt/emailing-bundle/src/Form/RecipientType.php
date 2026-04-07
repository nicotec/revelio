<?php

namespace Nicotec\EmailingBundle\Form;

use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Services\CrypterSsl;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RecipientType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('slug')
            ->add('modelName', TextType::class, [
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('modelIdentity', TextType::class, [
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('email', EmailType::class, [
                'constraints' => [
                    new NotBlank(),
                    new Email(),
                ],
            ])
            ->add('language', TextType::class, [
                'constraints' => new Length([
                    'min' => 2,
                    'max' => 3,
                ]),
            ])
            ->add('serializeInfos')
//            ->addEventListener(
//                FormEvents::PRE_SUBMIT,
//                [$this, 'onPreSubmit']
//            )
        ;
    }

    /**
     * @deprecated
     */
    public function onPreSubmit(FormEvent $event)
    {
        /** @var Recipient $data */
        $data = $event->getData();

        if (!isset($data['slug']) || !$data['slug']) {
            $data['slug'] = CrypterSsl::generateSecretKey();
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
