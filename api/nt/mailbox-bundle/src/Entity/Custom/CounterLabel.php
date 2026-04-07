<?php

namespace Nicotec\MailboxBundle\Entity\Custom;

final class CounterLabel
{
    public string $id;

    public string $name;

    public int $count = 0;
}
