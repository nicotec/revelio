<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\Provider;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProviderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private array $ntEmDefaults)
    {
        parent::__construct($registry, Provider::class);
    }

    public function defaultValues(): void
    {
        foreach ($this->ntEmDefaults['providers'] as $name => $extensions) {
            $provider = $this->findOneBy(['name' => $name]);

            if (!$provider) {
                $provider = (new Provider())
                    ->setName($name)
                    ->setExtensions($extensions)
                    ->setIsLock(true)
                    ->setIsActive(true);

                $this->_em->persist($provider);
                $this->_em->flush();
            }
        }
    }
}
