<?php

namespace Nicotec\MailboxBundle\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Services\Directory;

class EmailFilePostRemove
{
    public function __construct(private Directory $directory)
    {
    }

    public function postRemove(Email $email, LifecycleEventArgs $event): void
    {
        $this->directory->deleteEmailDir($email);
    }
}
