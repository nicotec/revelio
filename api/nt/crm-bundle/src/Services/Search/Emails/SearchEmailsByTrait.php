<?php

namespace Nicotec\CrmBundle\Services\Search\Emails;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr;
use Nicotec\CrmBundle\Entity\Method\Email;
use Nicotec\CrmBundle\Entity\Method\IsTrash;
use Nicotec\CrmBundle\Entity\Method\PersonName;
use ReflectionClass;

class SearchEmailsByTrait extends AbstractSearchEmails
{
    const EMAIL_FIELD = 'email';
    const IS_TRASH_FIELD = 'isTrash';

    private Expr $expr;
    private array $list = [];

    public function __construct(private EntityManagerInterface $em)
    {
        $this->expr = $this->em->getExpressionBuilder();
    }

    public function execute(): self
    {
        $this->byTraitEmail();

        return $this;
    }

    private function byTraitEmail(): void
    {
        $metas = $this->em->getConfiguration()->getMetadataDriverImpl()->getAllClassNames();

        foreach ($metas as $className) {
            $emailField = self::EMAIL_FIELD;

            if ($this->isClassUses(Email::class, $className)) {
                $qb = $this->em->getRepository($className)->createQueryBuilder('a')
                    ->select('DISTINCT a.' . $emailField . ', a.id')
                    ->andWhere('a.' . $emailField . ' IS NOT NULL AND a.' . $emailField . ' != \'\'')
                    ->andWhere($this->expr->like('a.' . $emailField, $this->expr->literal('%_@__%.__%')))
                    ->andWhere($this->expr->like('a.' . $emailField, $this->expr->literal('%' . $this->getText() . '%')))
//                    ->orderBy('a.updated', 'DESC') //@deprecated
                    //@todo ->orderBy('a.dateRgpd', 'DESC')
//                    ->groupBy('a.' . $emailField)
//                    ->distinct()
                    ->setMaxResults(20);

                if ($this->isClassUses(IsTrash::class, $className)) {
                    $qb->andWhere('a.' . self::IS_TRASH_FIELD . ' = 0');
                }

                if ($this->isClassUses(PersonName::class, $className)) {
                    $qb->addSelect('a.firstname, a.lastname');
                }

                $results = $qb->getQuery()->execute();

                if ($results) {
                    $shortName = (new ReflectionClass($className))->getShortName();
                    $emailsOption = [];

                    foreach ($results as $result) {
                        $emailLabel = $result[$emailField];
                        $emailName = null;
                        if (isset($result['firstname']) && isset($result['lastname'])) {
                            $emailName = trim($result['firstname'] . ' ' . $result['lastname']) ?? null;
                        }

                        $emailsOption[] = [
                            'id' => $result['id'],
                            'entity' => $className,
                            'email' => $emailLabel,
                            'label' => $emailLabel . ($emailName ? ' (' . $emailName . ')' : null),
                            'value' => $emailLabel . ($emailName ? '|' . $emailName : null)
                        ];
                    }

                    $this->addResults([
                        'entity' => $className,
                        'label' => ucfirst($shortName),
                        'options' => $emailsOption,
                    ]);
                }
            }
        }
    }

    private function isClassUses(string $trait, string $className): bool
    {
        $this->resetList();
        $this->assemblyClassUses($className);

        if (array_search($trait, $this->getList())) {
            return true;
        }

        return false;
    }

    private function resetList(): void
    {
        $this->list = [];
    }

    private function addList($element): void
    {
        $this->list[] = $element;
    }

    private function getList(): array
    {
        return $this->list;
    }

    private function assemblyClassUses(string $className): void
    {
        foreach (class_uses($className) as $classUse) {
            $this->addList($classUse);
            $this->assemblyClassUses($classUse);
        }
    }
}
