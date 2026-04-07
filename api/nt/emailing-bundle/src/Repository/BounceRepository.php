<?php

namespace Nicotec\EmailingBundle\Repository;

use DateTimeInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\External\NtEmailingBounce;
use Nicotec\EmailingBundle\Entity\Recipient;

class BounceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private array $ntEmClassNames = [])
    {
        parent::__construct($registry, Bounce::class);
    }

    public function isAddressExist(?string $address): bool
    {
        if ($this->findOneEntityByAddress($address)) {
            return true;
        }

        return false;
    }

    public function findEntityByAddress(array $addresses = []): array
    {
        $results = [];
        foreach ($addresses as $address) {
            $results[] = $this->findOneEntityByAddress($address);
        }

        return $results;
    }

    public function findOneEntityByAddress(string $address): ?object
    {
        if (filter_var($address, FILTER_VALIDATE_EMAIL)) {
            if ($this->ntEmClassNames) {
                foreach ($this->_em->getMetadataFactory()->getAllMetadata() as $metadata) {
                    if (in_array(NtEmailingBounce::class, class_uses($metadata->getName()))) {
                        $this->ntEmClassNames[] = $metadata->getName();
                    }
                }
            }

            foreach ($this->ntEmClassNames as $className) {
                $entity = $this->_em->getRepository($className)->findOneBy([
                    'email' => $address
                ]);

                if ($entity) {
                    return $entity;
                }
            }
        }

        return null;
    }

    public function addBounce(Domain            $domain,
                              string            $email,
                              DateTimeInterface $dateReceived,
                              ?string           $code = null,
                              ?string           $error = null,
                              bool              $isComplaint = false,
                              bool              $isWhitelist = false,
    ): void
    {
        $bounce = $this->findOneBy(['email' => $email]);

        if (null === $bounce) {
            $bounce = new Bounce();
            $bounce->setEmail(strtolower(trim($email)));
            $bounce->setDomain($domain);

            $this->_em->persist($bounce);
        }

        if (false === $bounce->getIsWhitelist()) {
            $bounce->setCode($code);
            $bounce->setError($error);
            $bounce->setIsComplaint($isComplaint);
            $bounce->setIsWhitelist($isWhitelist);
            $bounce->setDateReceived($dateReceived);
            $bounce->setIsToUpdateBdd(true);

            $this->_em->flush();

            $this->_em->getRepository(Recipient::class)->updateBounce($bounce);
        }
    }

    public function updateBounceInBdd(Bounce $bounce): void
    {
        /** @var NtEmailingBounce[] $entities */
        $entities = $this->findOneEntityByAddress($bounce->getEmail());

        foreach ($entities as $entity) {
            $entity->setNtEmBounce($bounce);
        }

        $this->_em->flush();
    }

    public function updateBounceInCampaign(Bounce $bounce): void
    {
        $this->_em->getRepository(Recipient::class)->updateBounce($bounce);
    }

    public function getBounce(Recipient $recipient): ?Bounce
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.email = :email')
            ->andWhere('a.code NOT LIKE :startCode')
            ->andWhere('a.isWhitelist = 0')
            ->setParameters([
                'email' => $recipient->getEmail(),
                'startCode' => '5%',
            ])
            ->getQuery()
            ->getOneOrNullResult();
    }
}
