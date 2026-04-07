<?php

namespace Nicotec\EmailingBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Entity\UserGroup;

class UserGroupRepository extends ServiceEntityRepository
{
    const USER_GROUP_NAME_DEFAULT = 'default';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserGroup::class);
    }

    public function createGroupDefault(): UserGroup
    {
        return $this->createGroup(self::USER_GROUP_NAME_DEFAULT);
    }

    public function createGroup(string $name = self::USER_GROUP_NAME_DEFAULT): UserGroup
    {
        $userGroup = $this->findOneBy(['slug' => $name]);

        if (!$userGroup) {
            $userGroup = new UserGroup();
            $userGroup->setSlug($name);
            $userGroup->setName($name);
//            $userGroup->setLanguagesAvailable(['en', 'fr', 'es', 'it', 'pt', 'de', 'nl', 'ja', 'zh', 'ar', 'ko']);

            $this->_em->persist($userGroup);
            $this->_em->flush($userGroup);
        }

        return $userGroup;
    }

    public function getUserGroupCurrent(): UserGroup
    {
        return $this->findOneBy(['slug' => self::USER_GROUP_NAME_DEFAULT]);
    }
}
