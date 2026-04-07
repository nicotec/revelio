<?php

namespace Nicotec\EmailingBundle\Services;

use Doctrine\ORM\AbstractQuery;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\QueryBuilder;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Entity\User;
use Nicotec\EmailingBundle\Mercure\RecipientManagementTopic;
use Nicotec\EmailingBundle\Util\CampaignStateEnum;

class RecipientAddManagement
{
    public function __construct(
        private EntityManagerInterface $em,
        private MessageBusEmailing     $busEmailing,
    )
    {
    }

    public function addRecipientUserEmailing(Campaign $campaign, ?string $language = null): Recipient
    {
        $data = [User::class => [$this->em->getRepository(User::class)->getUserEmailing()->getId()]];
        $data[User::class]['language'] = $language;

        $this->addRecipientsArray($campaign->getId(), $data);

        return $this->getRecipientUserEmailing($campaign);
    }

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
                $qb = $this->em->getRepository($classname)->createQueryBuilder('a');
                $qb->where($qb->expr()->in('a.id', array_slice($recipientIds, $offset, $length)));

//                die($classname);
                $this->addRecipientsQb($campaignId, $qb);

                $a++;
            }
        }

        return $a;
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

    private function addRecipients(string $campaignId, string $className, array $entities = []): int
    {
        $campaign = $this->em->getRepository(Campaign::class)->find($campaignId);

        $a = 0;
        foreach ($entities as $entity) {
            $recipient = $this->em->getRepository(Recipient::class)->findOneBy(['campaign' => $campaign, 'email' => $entity['email']]);

            if (!$recipient && filter_var($entity['email'], FILTER_VALIDATE_EMAIL)) {
                $recipient = (new Recipient())
                    ->setCampaign($campaign)
                    ->setModelName($className)
                    ->setModelId($entity['id'])
                    ->setEmail($entity['email'])
                    ->setFirstname((isset($entity['firstname'])) ? $entity['firstname'] : null)
                    ->setLastname((isset($entity['lastname'])) ? $entity['lastname'] : null)
                    ->setLanguage((isset($entity['language'])) ? $entity['language'] : null);

                $this->em->persist($recipient);

//                var_dump('----'.$entity['id'].'--'.$entity['email']);
//                die;

                $a++;
            }
        }

        if ($a > 0) {
            $this->em->flush();
            $this->updateCountRecipientCampaign($campaignId);
            $this->em->clear();
        }

        return $a;
    }

    public function updateCountRecipientCampaign(string $campaignId): void
    {
        $campaign = $this->em->getRepository(Campaign::class)->find($campaignId);
        $nb = $this->em->getRepository(Recipient::class)->count(['campaign' => $campaign]);
        $campaign->setCountAddress($nb);

        $this->em->flush();
    }

    public function getRecipientUserEmailing(Campaign $campaign): Recipient
    {
        return $this->em->getRepository(Recipient::class)->findOneBy([
            'campaign' => $campaign,
            'email' => $this->em->getRepository(User::class)->getUserEmailing()->getEmail()
        ]);
    }

    /**
     * @throws NonUniqueResultException
     */
    public function addRecipientsList(Campaign $campaign, array $data = []): array
    {
        die('-------------addRecipientsList-------------');
        $campaignId = $campaign->getId();
        $entities = [];

        foreach ($data as $infos) {
            $entity = $this->em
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

    public function addRecipientsDql(string $campaignId, string $className, string $dql, int $total): int
    {
        ini_set('memory_limit', '1G');

        $this->busEmailing->publish((new RecipientManagementTopic($campaignId))
            ->setIsStart(true)
            ->setNbRecipientInsert(0)
            ->setNbRecipientTotal($total));

        $a = 0;

        if ($total > 0) {
            $slice = 100;
            $nbPages = ceil($total / $slice);

            for ($i = 1; $i <= $nbPages; $i++) {
                $entities = $this->em->createQuery($dql)
                    ->setFirstResult(($i * $slice) - $slice)
                    ->setMaxResults($slice)
                    ->getArrayResult();

                $this->addRecipients($campaignId, $className, $entities);

                $this->busEmailing->publish((new RecipientManagementTopic($campaignId))
                    ->setNbRecipientTotal($total)
                    ->setNbRecipientInsert($i * $slice));

                $a++;
            }
        }

        $this->updateCountRecipientCampaign($campaignId);

        $this->updateCampaignState($campaignId, CampaignStateEnum::MUST_BE_SENT->value);

        $this->busEmailing->publish((new RecipientManagementTopic($campaignId))
            ->setIsFinish(true)
            ->setNbRecipientTotal($total)
            ->setNbRecipientInsert($total));

        return $a;
    }

    public function updateCampaignState(string $campaignId, string $state): void
    {
        $campaign = $this->em->getRepository(Campaign::class)->find($campaignId);
        $campaign->setState($state);

        $this->em->flush();
    }

    public function removeRecipientsAll(Campaign $campaign): void
    {
        $this->em->getRepository(Recipient::class)->createQueryBuilder('a')
            ->andWhere('campaign = :campaign')
            ->setParameter('campaign', $campaign)
            ->delete()
            ->getQuery()
            ->execute();
    }

    public function removeRecipientsArray(Campaign $campaign, array $data = []): void
    {
        foreach ($data as $className => $recipientsId) {
            $qb = $this->em->getRepository($className)->createQueryBuilder('a');
            $qb->where($qb->expr()->in('a.id', $recipientsId))
                ->andWhere('campaign = :campaign')
                ->setParameter('campaign', $campaign)
                ->delete()
                ->getQuery()
                ->execute();
        }
    }

    /**
     * @deprecated ?????
     */
    private function addRecipientsEmail(string $campaignId, array $emails = []): int
    {
        $campaign = $this->em->getRepository(Campaign::class)->find($campaignId);
        $a = 0;

        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                /** @var  $recipient */
                $recipient = $this->em->getRepository(Recipient::class)->findOneBy(['email' => $email]);

                if (!$recipient) {
                    $recipient = (new Recipient())
                        ->setCampaign($campaign)
                        ->setEmail($email);

                    $this->em->persist($recipient);
                    $this->em->flush();

                    $a++;
                }
            }
        }

        $this->updateCountRecipientCampaign($campaignId);

        return $a;
    }
}
