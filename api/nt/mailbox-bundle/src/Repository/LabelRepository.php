<?php

namespace Nicotec\MailboxBundle\Repository;

use Nicotec\MailboxBundle\Entity\Account;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\Label;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LabelRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Label::class);
    }

    /**
     * @todo à finir
     * @param Email $email
     */
    public function associate(Email $email): void
    {
        /** @var Label[] $labels */
        $labels = $this->findAll();

        foreach ($labels as $label) {
            $condition = 0;
            $exact = 0;

            if ($email->getFromAddress()) {
                $condition++;

                if (array_search($email->getFromAddress(), $label->getFromAddress())) {
                    $exact++;
                }
            }

            if ($email->getToAddress()) {
                $condition++;

                if (array_search($email->getToAddress(), $label->getToAddress())) {
                    $exact++;
                }
            }

            if ($email->getSubject()) {
                $condition++;

                if (preg_match('~' . $label->getSubject() . '~is', $email->getSubject())) {
                    $exact++;
                }
            }

            if ($email->getContent()) {
                $condition++;

                if (preg_match('~' . $label->getContent() . '~is', $email->getHtmlBody())
                    || preg_match('~' . $label->getContent() . '~is', $email->getTextBody())) {
                    $exact++;
                }
            }

            if ($condition === $exact) {
                $email->addLabel($label);
            }
        }
    }

    public function counters(Account $account = null): array
    {
        $labelCounts = [];

        $sql = "SELECT g.id, count(u.id) as count, g.name
                FROM Nicotec\MailboxBundle\Entity\Label g
                JOIN g.emails u";

        if ($account) {
            $sql .= " WHERE u.account = '" . $account->getId()."'";
        }

        $sql .= " GROUP BY g.id";

        $results = $this->_em->createQuery($sql)->getResult();

        foreach ($results as $result) {
            $labelCounts[] = [
                'id'    => $result['id'],
                'count' => $result['count'],
                'name'  => $result['name'],
            ];
        }

        return $labelCounts;
    }

}
