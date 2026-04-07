<?php

namespace Nicotec\MailboxBundle\Controller;

use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\Email;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntmb-inbox', name: 'inbox_')]
class InboxController extends AbstractController
{
    public function __construct()
    {
    }

    /**
     * @todo
     * Voir un email dans le file façon google
     */
    #[Route('/imap/{id}', name: 'email_all', methods: ['GET'])]
    public function getEmailsAll($id, EntityManagerInterface $em)
    {
        $emailsSearch = [];
        $emailFirst = $em->getRepository(Email::class)->find($id);

        if ($emailFirst) {
            $emailFirst->setIsRead(true);
            $emailFirst->setDateRead(new DateTime());
            $em->flush();

            $emailsSearch[$emailFirst->getCreated()->format('YmdHis')] = $emailFirst;

            foreach (array_merge($this->emailsOrigin($emailFirst), $this->emailsNext($em, $emailFirst))
                     as $emailSearch) {
                $emailsSearch[$emailFirst->getCreated()->format('YmdHis')] = $emailSearch;
            }

            ksort($emails);
        }

        return $this->json(array_values($emailsSearch), 200);
    }
}
