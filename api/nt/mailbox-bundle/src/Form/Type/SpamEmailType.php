<?php

namespace Nicotec\MailboxBundle\Form\Type;

use Nicotec\MailboxBundle\Form\Handler\SpamHandler;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SpamEmailType extends AbstractType
{
    /**
     * @deprecated
     * @param bool $isEmail
     */
    public function isEmail($isEmail = false)
    {
        $this->isEmail = $isEmail;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('isAuthorize', HiddenType::class, ['data' => $options['is_authorize']])
            ->add('email', TextType::class, ['attr' => [
                'placeholder' => 'Email ou domaine',
            ]])
            ->add('submit', SubmitType::class, ['label' => 'Ajouter un email ou domaine']);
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