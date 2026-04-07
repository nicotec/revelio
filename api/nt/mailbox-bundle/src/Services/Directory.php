<?php

namespace Nicotec\MailboxBundle\Services;

use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\RequestStack;

class Directory
{
    const DIR_ROOT = '/_mailbox';
    const DIR_ATTACHMENTS = '/_attachments';

    private string $url;

    public function __construct(RequestStack    $requestStack,
                                private ?string $ntMailboxStorage,
                                private ?string $ntMailboxRelativeUrl,
    )
    {
        if ($requestStack->getCurrentRequest()) {
            $this->url = $requestStack->getCurrentRequest()->getSchemeAndHttpHost();
        } else {
            $this->url = '[URL]'; //@todo ?????
        }
    }

    public function getStorage(): string
    {
        return $this->ntMailboxStorage;
    }

    public function getDirMailbox(): string
    {
        return $this->ntMailboxStorage . self::DIR_ROOT;
    }

    public function getDirAttachments(): string
    {
        return $this->getDirMailbox() . self::DIR_ATTACHMENTS;
    }

    public static function getDirPartielEmail(Email $email): string
    {
        return
            self::DIR_ROOT
            . self::DIR_ATTACHMENTS
            . '/' . $email->getAccount()->getId()
            . '/' . $email->getCreated()->format('Ym')
            . '/' . $email->getId();
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getUrlRelative(): string
    {
        return $this->ntMailboxRelativeUrl;
    }

    public function getDirEmail(Email $email): string
    {
        $dir = $this->getStorage() . $email->getDirPartiel();

        $fs = new Filesystem();
        $fs->mkdir($dir);

        return $dir;
    }

    public function getUrlEmail(Email $email): string
    {
        return $this->getUrl() . $this->getUrlRelative() . $email->getDirPartiel();
    }

    public function getDirEmailFile(EmailAttachment $emailAttachment): string
    {
        return $this->getDirEmail($emailAttachment->getEmail()) . '/'
            . $emailAttachment->getNameDirectory() . '.' . $emailAttachment->getExtension();
    }

    public function deleteEmailAttachmentFile(EmailAttachment $emailAttachment): void
    {
        $dirAttachmentFile = $this->getDirEmail($emailAttachment->getEmail()) . '/'
            . $emailAttachment->getNameDirectory() . '.' . $emailAttachment->getExtension();

        $fs = new Filesystem();

        if ($fs->exists($dirAttachmentFile)) {
            $fs->remove($dirAttachmentFile);
        }

        $this->deleteEmailDir($emailAttachment->getEmail());
    }


    public function deleteEmailDir(Email $email): void
    {
        $dirAttachment = $this->getDirEmail($email);

        $fs = new Filesystem();

        if ($fs->exists($dirAttachment)) {
            $finder = new Finder();
            $finder->in($dirAttachment);

            if ($finder->files()->count() === 0) {
                $fs->remove($dirAttachment);
            }
        }
    }
}
