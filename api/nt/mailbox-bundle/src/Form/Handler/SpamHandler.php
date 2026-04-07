<?php

namespace Nicotec\MailboxBundle\Form\Handler;

use AppBundle\Mailbox\Mailbox;
use Bo\AdminBundle\Entity\FetchmailSpam;
use Doctrine\Common\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\ParameterBag;
use Symfony\Component\HttpFoundation\RequestStack;

class SpamHandler
{
    const FORM_NAME = 'mailbox_form_spam';

    private $om;
    private $request;
    private $datas;
    private $errors;

    public function __construct(ObjectManager $om, RequestStack $requestStack)
    {
        $this->om      = $om;
        $this->request = $requestStack->getCurrentRequest();

        $this->errors = new ParameterBag();
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getRepositorySpam()
    {
        return $this->om->getRepository(Mailbox::ROOT_ENTITY . 'FetchmailSpam');
    }

    public function process()
    {
        $this->datas = $this->request->get(self::FORM_NAME);

        $this->datas['email']       = isset($this->datas['email']) ? trim($this->datas['email']) : false;
        $this->datas['text']        = isset($this->datas['text']) ? trim($this->datas['text']) : false;
        $this->datas['type']        = isset($this->datas['type']) ? $this->datas['type'] : false;
        $this->datas['isAuthorize'] = $this->datas['isAuthorize'] ? true : false;
        $this->datas['subject']     = false;
        $this->datas['body']        = false;

        if ($this->datas['email']) {
            $emailDomaine = str_pad($this->datas['email'], 30, 'a', STR_PAD_LEFT);

            if (!filter_var($emailDomaine, FILTER_VALIDATE_EMAIL)) {
                $this->errors->set('error', 'Email ou domaine non valide');
            }
        }

        if ($this->datas['text'] && strlen($this->datas['text']) < 5) {
            $this->errors->set('error', 'Texte trop coutrt');
        }

        if (!$this->datas['email'] && !$this->datas['text']) {
            $this->errors->set('error', 'Veuillez remplir le champ');
        }

        if ($this->datas['text']) {
            switch ($this->datas['type']) {
                case 1:
                    $this->datas['subject'] = $this->datas['text'];
                    $this->datas['body']    = $this->datas['text'];
                    break;
                case 2:
                    $this->datas['subject'] = $this->datas['text'];
                    break;
                case 3:
                    $this->datas['body']    = $this->datas['text'];
                    break;
            }
        }

        $fsExist = $this->getRepositorySpam()->findOneBy([
            'email' => $this->datas['email'],
            'subject' => $this->datas['subject'],
            'body' => $this->datas['body'],
        ]);
        if ($fsExist) {
            if ($fsExist->getIsAutorise() !== $this->datas['isAuthorize']) {
                $this->errors->set('error', '!!! Attention: Une règle contraire exist, vous devez la supprimer avant de l\'ajouter');
            } else {
                $this->errors->set('error', 'Cette règle existe déjà');
            }
        }

        if ($this->errors->count()) {
            return false;
        }

        return true;
    }

    public function getIsAuthorize()
    {
        return $this->datas['isAuthorize'];
    }

    public function success()
    {
        $fs = new FetchmailSpam();
        $this->om->persist($fs);

        $fs->setIsAutorise($this->datas['isAuthorize']);
        $fs->setEmail($this->datas['email']);
        $fs->setSubject($this->datas['subject']);
        $fs->setBody($this->datas['body']);

        $this->om->flush();
    }

    public function delete($id)
    {
        $spam = $this->getRepositorySpam()->find($id);

        $this->om->remove($spam);
        return $this->om->flush();
    }
}