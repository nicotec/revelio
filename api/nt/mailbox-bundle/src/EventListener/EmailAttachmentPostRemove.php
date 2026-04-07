<?php

namespace Nicotec\MailboxBundle\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Nicotec\MailboxBundle\Services\Directory;

class EmailAttachmentPostRemove
{
    public function __construct(private Directory $directory)
    {
    }

    public function postRemove(EmailAttachment $emailAttachment, LifecycleEventArgs $event): void
    {
        $this->directory->deleteEmailAttachmentFile($emailAttachment);
    }
}
