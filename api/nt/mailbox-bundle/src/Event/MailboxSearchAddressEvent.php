<?php

namespace Nicotec\MailboxBundle\Event;

use Doctrine\ORM\EntityManagerInterface;
use ReflectionClass;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * @deprecated
 */
class MailboxSearchAddressEvent extends Event
{
    const NAME = 'mailbox.searchAddress';

    public function __construct(private EntityManagerInterface $em, private ?string $text, private array $resultsAll = [])
    {
    }

    public function getEm(): EntityManagerInterface
    {
        return $this->em;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function addResultsByClassname(string $className, string $field, array $restrictions = []): void
    {
        $qb = $this->em->getRepository($className)->createQueryBuilder('a');
        $qb->select('a.' . $field)
            ->andWhere($qb->expr()->like('a.' . $field, $qb->expr()->literal('%' . $this->getText() . '%')))
            ->orderBy('a.email')
            ->setMaxResults(100);

        foreach ($restrictions as $restrictionField => $restrictionValue) {
            $qb->andWhere('a.' . $restrictionField . ' = :' . $restrictionField)
                ->setParameter($restrictionField, $restrictionValue);
        }

        $results = $qb->getQuery()->execute();

        $emails = [];

//        echo $field;
//        echo count($results);

        if ($results) {
            $shortName = (new ReflectionClass($className))->getShortName();

            foreach ($results as $result) {
                $ee = $result[$field];

                if (!isset($emailsExist[$ee])) {
                    $emails[0]['label'] = ucfirst($shortName);
                    $emails[0]['options'][] = [
                        'label' => $ee,
                        'value' => $ee
                    ];

                    $emailsExist[$ee] = true;
                }
            }
        }

//        dump($emails);
//        die;

        $this->addResults($emails);
    }

    public function addResults(array $results = []): void
    {
        $this->resultsAll = array_merge($this->resultsAll, $results);
    }

    public function getResults(): array
    {
        return $this->resultsAll;
    }
}
