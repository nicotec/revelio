<?php

namespace Nicotec\MailboxBundle\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Services\Directory;

class EmailFilePreRemove
{
    public function __construct(private Directory $directory)
    {
    }

    public function preRemove(Email $email, LifecycleEventArgs $event): void
    {
        $om = $event->getObjectManager();

        /** @var Email[] $emailsLinked */
        $emailsLinked = $om->getRepository(Email::class)->findBy(['emailOrigin' => $email]);

        if ($emailsLinked) {
            foreach ($emailsLinked as $emailLinked) {
                if ($emailOrigin = $email->getEmailOrigin()) {
                    $emailLinked->setEmailOrigin($emailOrigin);
                } else {
                    $emailLinked->setEmailOrigin(null);
                }
            }
        }

        $om->flush();
    }
}
