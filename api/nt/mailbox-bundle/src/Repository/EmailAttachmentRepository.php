<?php

namespace Nicotec\MailboxBundle\Repository;

use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method EmailAttachment|null find($id, $lockMode = null, $lockVersion = null)
 * @method EmailAttachment|null findOneBy(array $criteria, array $orderBy = null)
 * @method EmailAttachment[]    findAll()
 * @method EmailAttachment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EmailAttachmentRepository extends ServiceEntityRepository
{
    private $ntMailboxStorage;

    public function __construct(ManagerRegistry $registry, string $ntMailboxStorage)
    {
        $this->ntMailboxStorage = $ntMailboxStorage;

        parent::__construct($registry, EmailAttachment::class);
    }

    /**
     * @deprecated
     * @todo Faire aussi pour : AWS, FTP, Distant
     */
    public function removeFile(EmailAttachment $attachment)
    {
        $pathname = $this->ntMailboxStorage . $attachment->getDirectory() ? $attachment->getDirectory() . '/' : ''
            . $attachment->getNameDirectory();

        @unlink($pathname);
    }
}
