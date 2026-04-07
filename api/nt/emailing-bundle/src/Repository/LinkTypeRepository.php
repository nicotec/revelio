<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\LinkType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LinkTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkType::class);
    }

    public function createLinkTypeDefault()
    {
        foreach (LinkType::CODE_DEFAULTS as $code) {
            $linkTypeExist = $this->_em->getRepository(LinkType::class)
                ->findOneBy(['code' => $code]);

            if (!$linkTypeExist) {
                $linkType = new LinkType();
                $linkType->setCode($code);

                $this->_em->persist($linkType);
                $this->_em->flush($linkType);
            }
        }
    }
}
