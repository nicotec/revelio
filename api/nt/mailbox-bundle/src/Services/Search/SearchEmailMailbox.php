<?php

namespace Nicotec\MailboxBundle\Services\Search;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr;
use Nicotec\MailboxBundle\Entity\Email;

/**
 * @todo
 */
class SearchEmailMailbox
{
    private Expr $expr;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->expr = $this->em->getExpressionBuilder();
    }

    public function execute(): self
    {
        $this->getEmails();

        return $this;
    }

    public function getEmails()
    {
        $this->em->getRepository(Email::class)->searchEmails($this->getText());

//        $emailRep = $this->em->getRepository('NicotecMailboxBundle:Email');
//        $emails = $emailRep->createQueryBuilder('a')
//            ->select('a.id, a.subject as element, a.fromAddress as element2, a.toAddress as element3, a.updated as updated')
//            ->where($this->expr->like('a.subject', $this->expr->literal('%' . $this->getText() . '%')))
//            ->setMaxResults(100)
//            ->orderBy('a.created', 'DESC');
//        $this->addResults('Emails', 100, $emailRep, $emails);
    }
}
