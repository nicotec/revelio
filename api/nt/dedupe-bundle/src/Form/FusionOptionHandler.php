<?php

namespace Nicotec\DedupeBundle\Form;

use Nicotec\DedupeBundle\Manager\DedupeManager;
use Nicotec\DedupeBundle\Entity\Profile;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;

class FusionOptionHandler
{
    public function __construct(private FormInterface $form, private Request $request, private DedupeManager $om, private Profile $profile)
    {
    }

    public function process(): bool
    {
        $this->form->handleRequest($this->request);

        if ($this->form->isSubmitted() && $this->form->isValid()) {
            $data = $this->form->getData();

            return $this->success($data);
        }

        return false;
    }

    public function success($data): bool
    {
        $this->profile->setDataConfig($data);

        $this->om->flush();

        return true;
    }
}
