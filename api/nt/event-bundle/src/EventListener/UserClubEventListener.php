<?php

namespace Nicotec\EventBundle\EventListener;

use App\Entity\Shareholder;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Nicotec\EventBundle\Entity\External\NtEventClubTrait;

/**
 * @deprecated
 */
class UserClubEventListener
{
    private ?string $email;

    public function postLoad(LifecycleEventArgs $args): void
    {
        if ($this->isValid($args)) {
            /** @var NtEventClubTrait $entity */
            $entity = $args->getObject();

            $this->email = $entity->getEmail();
        }
    }

    public function postFlush(LifecycleEventArgs $args): void
    {
        if ($this->isValid($args)) {
            /** @var NtEventClubTrait $entity */
            $entity = $args->getObject();

            if ($entity->getNtEventUserClub() && $entity->getEmail()) {
                if ($this->email !== $entity->getEmail()) {
                    $userClub = $entity->getNtEventUserClub();
                    $userClub->setEmail($entity->getEmail());
                    $userClub->setFirstname($entity->getFirstname());
                    $userClub->setLastname($entity->getLastname());
                    $userClub->setLanguage($entity->getLanguage());

                    $memories = $userClub->getMemories();
                    $memories[Shareholder::class . '|' . $entity->getId()] = true;
                    $userClub->setMemories($memories);

                    $args->getObjectManager()->flush();
                }
            }

            die('-UserClubEventListener-postFlush-' . class_uses($entity));
        }
    }

    private function isValid(LifecycleEventArgs $args): bool
    {
        if (in_array(NtEventClubTrait::class, class_uses($args->getObject()))) {
            return true;
        }

        return false;
    }
}
