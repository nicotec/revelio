<?php

namespace Nicotec\MailboxBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class MailType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('subject')
            ->add('fromaddress')
            ->add('toaddress')
            ->add('bodyHtml')
            ->add('signature')
            ->add('cc')
            ->add('bcc')
        ;
    }

    public function getName()
    {
        return 'form_mail';
    }
}