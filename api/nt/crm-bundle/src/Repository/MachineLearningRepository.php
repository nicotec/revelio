<?php

namespace Nicotec\CrmBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\CrmBundle\Entity\MachineLearning;
use Nicotec\CrmBundle\Util\MachineLearningHelper;
use Symfony\Component\Security\Core\User\UserInterface;

class MachineLearningRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MachineLearning::class);
    }

    public function findByOrder(?UserInterface $user = null, string $slug = '', ?string $name = null, $limit = null): MachineLearningHelper
    {
        $results = $this->findBy([
            'user' => $user,
            'slug' => $slug,
            'name' => $name,
        ], [
            'priority' => 'desc',
            'updated' => 'desc',
        ], $limit);

        return new MachineLearningHelper($results);
    }

    public function editBySlug(?UserInterface $user = null, string $slug = '', ?string $name = null, array $elements = []): void
    {
        $addPoint = 3;
        $persistence = 5;

        $maxPoint = $persistence * $addPoint;

        //<<<select
        $mls = $this->findByOrder($user, $slug, $name);
        $mlSelect = null;
        if ($mls->getIsResults()) {
            $mlSelect = $mls->findFirstResult();
        }

        if (!$mlSelect) {
            $mlSelect = (new MachineLearning())
                ->setUser($user)
                ->setSlug($slug)
                ->setName($name)
                ->setPriority($addPoint + 1);

            $this->_em->persist($mlSelect);
        } else {
            $c = (($point = ($mlSelect->getPriority() + $addPoint + 1)) >= $maxPoint) ? $maxPoint : $point;
            $mlSelect->setPriority($c);
        }

        $mlSelect->setElements($elements);

        $this->_em->flush();
        //>>>select

        //<<<all
        foreach ($mls->getResults() as $ml) {
            $ml->setPriority($ml->getPriority() - 1); //ok

            if ($ml->getPriority() <= 0) {
                $this->_em->remove($ml);
            }
        }
        $this->_em->flush();
        //>>>all
    }
}
