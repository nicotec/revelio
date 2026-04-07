<?php

namespace Nicotec\EmailingBundle\Util;

use Doctrine\ORM\EntityManagerInterface;

/**
 * @deprecated non mais à finir
 * @todo ????
 * Class LogDatabase
 * @package Nicotec\EmailingBundle\Util
 */
class LogDatabase
{
    const CODES = [
        'C01' => ['Creation campagne %s'],
        'C01' => ['Modification campagne %s'],
        'C01' => ['Ajout de %s destinataire(s)'],
        'C01' => ['Suppression de %s destinataire(s)'],
        'C01' => ['Suppression campagne %s'],
//        '201' => 'Change de langue : %s',
    ];

    public function __construct(EntityManagerInterface $om)
    {
    }
}
