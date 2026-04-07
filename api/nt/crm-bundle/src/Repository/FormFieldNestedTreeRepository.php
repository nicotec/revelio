<?php

namespace Nicotec\CrmBundle\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Gedmo\Tree\Entity\Repository\NestedTreeRepository;
use Nicotec\CrmBundle\Entity\FormFieldNestedTree;

class FormFieldNestedTreeRepository extends NestedTreeRepository
{
    public function __construct(EntityManagerInterface $manager)
    {
        parent::__construct($manager, $manager->getClassMetadata(FormFieldNestedTree::class));
    }
}
