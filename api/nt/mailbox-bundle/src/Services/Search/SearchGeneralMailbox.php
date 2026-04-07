<?php

namespace Nicotec\MailboxBundle\Services\Search;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr;
use Nicotec\CrmBundle\Services\Search\General\AbstractSearchGeneral;
use Nicotec\MailboxBundle\Entity\Email;

class SearchGeneralMailbox extends AbstractSearchGeneral
{
    private Expr $expr;

    public function __construct(private readonly EntityManagerInterface $em)
    {
        $this->expr = $this->em->getExpressionBuilder();
    }

    public function execute(): self
    {
        $this->getEmails();

        return $this;
    }

    public function getEmails(): void
    {
        sleep(4);

        $emailRep = $this->em->getRepository(Email::class);

        $emails = $emailRep->createQueryBuilder('a')
            ->select('a.id, a.subject as element, a.fromAddress as element2, a.toAddresses as element3, a.updated as updated')
            ->where($this->expr->like('a.subject', $this->expr->literal('%' . $this->getText() . '%')))
            ->setMaxResults(100)
            ->orderBy('a.created', 'DESC');

        $this->addResults('Emails', 100, $emailRep, $emails);
    }
}
