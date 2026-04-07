<?php

namespace Nicotec\MailboxBundle\Util;

use DateTime;
use Nicotec\MailboxBundle\Manager\MailboxManager;
use Nicotec\MailboxBundle\Model\Mail;
use Pagerfanta\Pagerfanta;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Router;

/**
 * @deprecated
 * Class MailboxStore
 * @package Nicotec\MailboxBundle\Util
 */
class MailboxStore
{
    const SESSION_COMPTE_ID = 'compteId';

    private $om;
    private $request;
    private $session;
    private $router;
    private $conditions = [];
    private $search = [];
    private $orderBys = [];

    public function __construct(MailboxManager $manager, RequestStack $requestStack, Router $router)
    {
        $this->om = $manager;
        $this->request = $requestStack->getCurrentRequest();
        $this->session = $this->request->getSession();
        $this->router = $router;
    }

    public function byMails($type, $sort = false, $search = false)
    {
        $this->type = $type;
        $this->sort = $sort;
        $this->search = $search;

        $this->{'by' . ucfirst($type)}();

        return $this;
    }

    public function updateMails($type)
    {
        $this->{'update' . ucfirst($type)}();
    }

    public function getNbResults()
    {
        $this->addAccountRestriction();

        $count = $this->om->getRepository('Mail')->count($this->conditions, $this->orderBys, $this->search);

        return $count;
    }

    /**
     * @return Pagerfanta
     */
    public function getPager($page, $link)
    {
        $linkFilter = $link >= 200 ? 200 : $link;
        $offset = $page * $linkFilter - $linkFilter;
        $length = $offset + $linkFilter;

        $this->orderBys = $this->sort ? explode($this->sort) : $this->orderBys;

        $adapter = $this->om->getRepository('Mail')->getAdapterPager($offset, $length, $this->conditions, $this->orderBys, $this->search);

        $pager = new Pagerfanta($adapter);
        $pager->setCurrentPage($page);
        $pager->setMaxPerPage($linkFilter);

        return $pager;
    }

    public function getComptes()
    {
        $comptes = $this->om->getRepository('Account')->findBy(['isActive' => true]);

        return $comptes;
    }

    public function changeAccountByCode($id = false)
    {
        if ($id) {
            $this->session->set(self::SESSION_COMPTE_ID, $id);
        } else {
            $this->session->remove(self::SESSION_COMPTE_ID);
        }
    }

    public function editMailDraft($id, $toaddress)
    {
        /* @var $mail Mail */
        if ($id) {
            die($id);
            $mail = $this->om->getRepository('Mail')->find($id);
        } else {
            $mail = $this->om->createModel('Mail');
            $mail->setToaddress($toaddress);
            $mail->setIsDraft(true);

            $this->om->persist($mail);
            $this->om->flush();
        }

        return $mail;
    }

    private function addAccountRestriction()
    {
        if ($this->session->has(self::SESSION_COMPTE_ID)) {
            $this->conditions['account'] = $this->session->get(self::SESSION_COMPTE_ID);
        }
    }

    public function byAll()
    {
        $this->conditions = array();
    }

    public function byBdr()
    {
        $this->conditions = array(
            'isSpam'     => false,
            'isSent' => false,
            'isArchive'  => false,
            'isTrash'   => false,
            'isDraft'    => false,
        );
    }

    public function updateBdr($ids)
    {
        foreach ($ids as $id) {
            $mail = $this->getRepository('Mail')->find($id);
            $mail->setIsArchive(false);
            $mail->setIsDeleted(false);
            $mail->setIsSpam(false);
        }

        $this->om->flush();
    }

    public function byUnread()
    {
        $this->conditions = array(
            'isSpam'     => false,
            'isSeen'     => false,
            'isSent' => false,
            'isArchive'  => false,
            'isTrash'   => false,
            'isDraft'    => false,
        );
    }

    public function updateUnread($ids)
    {
        foreach ($ids as $id) {
            $fetchmail = $this->getRepository('Mail')->find($id);
            $fetchmail->setIsSeen(false);
            $fetchmail->setDateAction(new DateTime);
        }

        $this->om->flush();
    }

    public function byDraft()
    {
        $this->conditions = array(
            'isDraft'  => true,
            'isTrash' => false,
        );
    }

    public function bySpam()
    {
        $this->conditions = array(
            'isSpam'   => true,
            'isTrash' => false,
        );
    }

    public function updateSpam($ids)
    {
        foreach ($ids as $id) {
            $mail = $this->getRepository('Mail')->find($id);
            $mail->setIsSpam(true);
            $mail->setDateAction(new DateTime);

            $spam = $this->om->getRepository('Spam')->findOneBy(['email' => $mail->getFromaddress()]);
            if (!$spam) {
                $spam = $this->om->createModel('Spam');
                $this->om->persist($spam);
            }

            $spam->setEmail($mail->getFromaddress());
            $spam->setIsAuthorize(true);
        }

        $this->om->flush();
    }

    public function updateNoSpam($ids)
    {
        foreach ($ids as $id) {
            $mail = $this->getRepository('Mail')->find($id);
            $mail->setIsSpam(false);
            $mail->setDateAction(new DateTime);

            $spams = $this->om->getRepository('Spam')->findBy(['email' => $mail->getFromaddress()]);
            foreach ($spams as $spam) {
                $this->om->remove($spam);
            }
        }

        $this->om->flush();
    }

    public function bySend()
    {
        $this->conditions = array(
            'isSent' => true,
            'isTrash'   => false,
        );
    }

    public function byArchive()
    {
        $this->conditions = array(
            'isArchive'  => true,
            'isSpam'     => false,
            'isSent' => false,
            'isTrash'   => false,
        );
    }

    public function updateArchive($ids)
    {
        foreach ($ids as $id) {
            $fetchmail = $this->getRepository('Mail')->find($id);
            $fetchmail->setIsArchive(true);
            $fetchmail->setIsSent(false);
            $fetchmail->setIsDeleted(false);
            $fetchmail->setIsSpam(false);
            $fetchmail->setDateAction(new DateTime);
        }

        $this->om->flush();
    }

    public function byTrash()
    {
        $this->conditions = array(
            'isTrash' => true,
        );
    }

    /**
     * Update les emails dans la corbeille ou/et les supprimes
     * @param type $ids
     */
    public function updateDelete($ids)
    {
        foreach ($ids as $id) {
            /* @var $mail Mail */
            $mail = $this->getRepository('Mail')->find($id);
            if ($mail->getIsTrash() || $mail->getIsSpam() || $mail->getIsDraft()) {

                foreach ($mail->getAttachments() as $fa) {
                    $this->om->remove($fa);

                    //@todo delete attachements
                }

                foreach ($mail->getFetchmailReponses() as $fr) {
                    $this->om->remove($fr);
                }

                foreach ($mail->getFetchmailResponses() as $fsr) {
                    $this->om->remove($fsr);
                }

                $this->om->remove($mail);
            } else {
                $mail->setIsDeleted(true);

                $mail->setUpdated(new DateTime);
            }
        }

        $this->om->flush();
    }

    /**
     * Liste des emails pour l'autocompletion dans les réponses
     * @return array
     */
    public function getListeEmails($emailsSelected = [], array $users = [])
    {
        $aEmails = [];
//        $aEmailSelected = [];
        $aEmailsFinal = [];

        //on transforme
        foreach ($emailsSelected as $emailSelected) {
            $aEmails[$emailSelected] = $emailSelected;
        }

        //Ajout dans la liste de CarnetAdresse
        $carnetAdresses = $this->om->getRepository('CarnetAdresse')->findAll();
        foreach ($carnetAdresses as $carnetAdresse) {
            if (filter_var($carnetAdresse->getEmail(), FILTER_VALIDATE_EMAIL)) {
                $aEmails[strtolower($carnetAdresse->getEmail())] = $carnetAdresse->getPrenom() . ' ' . $carnetAdresse->getNom() . ' <' . $carnetAdresse->getEmail() . '>';
            }
        }

        //Ajout dans la liste des comptes utilisateurs
        foreach ($users as $user) {
            if (filter_var($user->getEmail(), FILTER_VALIDATE_EMAIL)) {
                $aEmails[strtolower($user->getEmail())] = $user->getPrenom() . ' ' . $user->getNom() . ' <' . $user->getEmail() . '>';
            }
        }

        //complément de la listes
        foreach ($aEmails as $email => $value) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $isSelected = false;
                if (false !== in_array(strtolower($email), $emailsSelected)) {
                    $isSelected = true;
                }

                $aEmailsFinal[strtolower($email)] = [
                    'value'      => $value,
                    'isSelected' => $isSelected,
                ];
            }
        }

        return $aEmailsFinal;
    }
}
