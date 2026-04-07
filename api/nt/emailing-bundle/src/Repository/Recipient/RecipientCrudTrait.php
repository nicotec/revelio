<?php

namespace Nicotec\EmailingBundle\Repository\Recipient;

use Doctrine\ORM\AbstractQuery;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\QueryBuilder;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Entity\User;

/**
 * @deprecated
 */
trait RecipientCrudTrait
{
    /**
     * @deprecated
     */
    public function addRecipientUserEmailing(Campaign $campaign, ?string $language = null): Recipient
    {
        $data = [User::class => [$this->_em->getRepository(User::class)->getUserEmailing()->getId()]];
        $data[User::class]['language'] = $language;

        $this->addRecipientsArray($campaign->getId(), $data);

        return $this->getRecipientUserEmailing($campaign);
    }

    /**
     * @deprecated
     */
    public function getRecipientUserEmailing(Campaign $campaign): Recipient
    {
        return $this->findOneBy([
            'campaign' => $campaign,
            'email' => $this->_em->getRepository(User::class)->getUserEmailing()->getEmail()
        ]);
    }

    /*
     * $data = [
     *      Shareholder::class OR 'tablename' => [
     *          'e21da06e-50ec-4449-af51-1715724dccf7',
     *          'c5794fbf-83ec-4169-b2bf-452774802483',
     *      ],
     *      Management::class OR 'tablename' => [
     *          'e21da06e-50ec-4449-af51-1715724dccf7',
     *          'c5794fbf-83ec-4169-b2bf-452774802483',
     *      ]
     * ]
     */
    /**
     * @deprecated
     */
    public function addRecipientsArray(string $campaignId, array $data = []): int
    {
//        die('----------addRecipientsArray------------');
        $slice = 100;
        $a = 0;

        foreach ($data as $classname => $recipientIds) {
            $total = count($recipientIds);
            $nbPage = ceil($total / $slice);

            for ($i = 1; $i <= $nbPage; $i++) {
                $offset = ($i - 1) * $slice;
                $length = $i * $slice;

                //@todo vérifier que le $qb est compatible avec NtEmailingCampaigns (les champs obligatoire au moins)
                $qb = $this->_em->getRepository($classname)->createQueryBuilder('a');
                $qb->where($qb->expr()->in('a.id', array_slice($recipientIds, $offset, $length)));

//                die($classname);
                $this->addRecipientsQb($campaignId, $qb);

                $a++;
            }
        }

        return $a;
    }

    /**
     * @throws NonUniqueResultException
     */
    /**
     * @deprecated
     */
    public function addRecipientsList(Campaign $campaign, array $data = []): array
    {
        die('-------------addRecipientsList-------------');
        $campaignId = $campaign->getId();
        $entities = [];

        foreach ($data as $infos) {
            $entity = $this->_em
                ->createQuery("SELECT a FROM " . $infos['e'] . " a WHERE a.id='" . $infos['id'] . "'")
                ->setMaxResults(1)
                ->getOneOrNullResult(AbstractQuery::HYDRATE_ARRAY);

            if ($entity) {
                $this->addRecipients($campaignId, $infos['e'], [$entity]);
                $entities[] = $entity;
            }
        }

        return $entities;
    }

    /**
     * @deprecated
     */
    public function addRecipientsDql(string $campaignId, string $className, string $dql, int $total): int
    {
        $a = 0;

        if ($total > 0) {
            $slice = 100;
            $nbPages = ceil($total / $slice);

            for ($i = 1; $i <= $nbPages; $i++) {
                $entities = $this->_em->createQuery($dql)
                    ->setFirstResult(($i * $slice) - $slice)
                    ->setMaxResults($slice)
                    ->getArrayResult();

                $this->addRecipients($campaignId, $className, $entities);

                $a++;
            }
        }

        $this->updateCountRecipientCampaign($campaignId);

        return $a;
    }

    /**
     * @deprecated
     */
    public function addRecipientsQb(string $campaignId, QueryBuilder $qb): int
    {
        $alias = $qb->getRootAliases()[0];
        $total = (clone $qb)->select('COUNT(' . $alias . '.id) as count')->getQuery()->getSingleScalarResult();
        $a = 0;

        if ($total > 0) {
            $slice = 100;
            $nbPages = ceil($total / $slice);

            for ($i = 1; $i <= $nbPages; $i++) {
                $entities = $qb
                    ->setFirstResult(($i * $slice) - $slice)
                    ->setMaxResults($slice)
                    ->getQuery()
                    ->getArrayResult();

                $this->addRecipients($campaignId, $qb->getRootEntities()[0], $entities);

                $a++;
            }
        }

        return $a;
    }

    /**
     * @deprecated
     */
    private function addRecipients(string $campaignId, string $className, array $entities = []): int
    {
        $campaign = $this->_em->getRepository(Campaign::class)->find($campaignId);

        $a = 0;
        foreach ($entities as $entity) {
            $recipient = $this->findOneBy(['campaign' => $campaign, 'email' => $entity['email']]);

            if (!$recipient && filter_var($entity['email'], FILTER_VALIDATE_EMAIL)) {
                $recipient = (new Recipient())
                    ->setCampaign($campaign)
                    ->setModelName($className)
                    ->setModelId($entity['id'])
                    ->setEmail($entity['email'])
                    ->setFirstname((isset($entity['firstname'])) ? $entity['firstname'] : null)
                    ->setLastname((isset($entity['lastname'])) ? $entity['lastname'] : null)
                    ->setLanguage((isset($entity['language'])) ? $entity['language'] : null);

                $this->_em->persist($recipient);

//                var_dump('----'.$entity['id'].'--'.$entity['email']);
//                die;

                $a++;
            }
        }

        if ($a > 0) {
            $this->_em->flush();
            $this->updateCountRecipientCampaign($campaignId);
            $this->_em->clear();
        }

        return $a;
    }

    /**
     * @deprecated ?????
     */
    private function addRecipientsEmail(string $campaignId, array $emails = []): int
    {
        $campaign = $this->_em->getRepository(Campaign::class)->find($campaignId);
        $a = 0;

        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                /** @var  $recipient */
                $recipient = $this->findOneBy(['email' => $email]);

                if (!$recipient) {
                    $recipient = (new Recipient())
                        ->setCampaign($campaign)
                        ->setEmail($email);

                    $this->_em->persist($recipient);
                    $this->_em->flush();

                    $a++;
                }
            }
        }

        $this->updateCountRecipientCampaign($campaignId);

        return $a;
    }

    /**
     * @deprecated
     */
    public function updateCountRecipientCampaign(string $campaignId): void
    {
        $campaign = $this->_em->getRepository(Campaign::class)->find($campaignId);
        $nb = $this->_em->getRepository(Recipient::class)->count(['campaign' => $campaign]);
        $campaign->setCountAddress($nb);
        $this->_em->flush();
    }

    /**
     * @deprecated
     */
    public function removeRecipientsAll(Campaign $campaign): void
    {
        $this->_em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->andWhere('campaign = :campaign')
            ->setParameter('campaign', $campaign)
            ->delete()
            ->getQuery()
            ->execute();
    }

    /**
     * @deprecated
     */
    public function removeRecipientsArray(Campaign $campaign, array $data = []): void
    {
        foreach ($data as $className => $recipientsId) {
            $qb = $this->_em->getRepository($className)->createQueryBuilder('a');
            $qb->where($qb->expr()->in('a.id', $recipientsId))
                ->andWhere('campaign = :campaign')
                ->setParameter('campaign', $campaign)
                ->delete()
                ->getQuery()
                ->execute();
        }
    }
}
