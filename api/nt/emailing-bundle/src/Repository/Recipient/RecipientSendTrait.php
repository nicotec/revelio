<?php

namespace Nicotec\EmailingBundle\Repository\Recipient;

use Doctrine\ORM\QueryBuilder;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Recipient;

trait RecipientSendTrait
{
    private int $sendTry = 3;

    private function qbRecipientRest(Campaign $campaign): QueryBuilder
    {
        return $this->createQueryBuilder('a')
            ->where('a.campaign = :campaign')
            ->andWhere('a.isSend = :false')
            ->andWhere('a.isFailed = :false')
            ->andWhere('a.sendTry < :sendTry')
            ->setParameters([
                'campaign' => $campaign,
                'false'   => false,
                'sendTry'  => $this->sendTry,
            ]);
    }

    /**
     * Destinataire : reste à envoyer
     *
     * @return array|Recipient[]
     */
    public function getStillToSendRecipients(Campaign $campaign, int $page = 1, int $limit = 0): ?array
    {
        $qb = $this->qbRecipientRest($campaign);

        if ($limit) {
            $qb->setFirstResult(($limit * $page) - $limit);
            $qb->setMaxResults($limit);
        }

        return $qb->orderBy('a.isVip', 'DESC')
            ->addOrderBy('a.created', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->execute();
    }

    public function countStillToSendRecipients(Campaign $campaign): int
    {
        return $this->qbRecipientRest($campaign)
            ->select('COUNT(a.id) as id')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countNoSendToMuchFailedRecipients(Campaign $campaign): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id) as id')
            ->where('a.campaign = :campaign')
            ->andWhere('(a.isFailed = :isFailed OR a.sendTry >= :sendTry)')
            ->setParameters([
                'campaign' => $campaign,
                'sendTry'  => $this->sendTry,
                'isFailed'  => true,
            ])
            ->getQuery()
            ->getSingleScalarResult();
    }
}
