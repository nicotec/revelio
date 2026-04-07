<?php

namespace Nicotec\MailboxBundle\Form\Type;

use Nicotec\MailboxBundle\Form\Handler\SpamHandler;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SpamTextType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('isAuthorize', HiddenType::class, [
                'data' => $options['is_authorize'],
            ])
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'Dans le sujet et le corps' => 1,
                    'Dans le sujet'             => 2,
                    'Dans le corps'              => 3,
                ],
            ])
            ->add('text', TextType::class, ['attr' => [
                'placeholder' => 'mot ou phrase',
            ]])
            ->add('submit', SubmitType::class, ['label' => 'Ajouter un texte']);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'translation_domain' => 'mailbox',
            'is_authorize'       => false,
        ]);
    }

    public function getBlockPrefix()
    {
        return SpamHandler::FORM_NAME;
    }
}