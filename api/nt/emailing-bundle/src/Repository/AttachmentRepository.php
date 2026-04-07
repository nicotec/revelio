<?php

namespace Nicotec\EmailingBundle\Repository;

use Nicotec\EmailingBundle\Entity\Attachment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\EmailingBundle\Services\Directory;

class AttachmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, Directory $directory)
    {
        parent::__construct($registry, Attachment::class);
    }

    public function clearAttachment(Attachment $attachment)
    {
        //@todo DEMAIN
//        $this->_em->find();
    }
}
