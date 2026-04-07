<?php

namespace Nicotec\EmailingBundle\EmailMarketing;

use Symfony\Component\Mailer\MailerInterface;

interface ListInterface
{
    public function getSlug(): string;

    public function getSpfDomain(): string;

    public function updateDomain();

    public function getBounces();

    public function updateBounces(): int;

    public function getComplaints();

    public function updateComplaints(): int;

    public function mailer(): MailerInterface;
}
