<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance;

use Doctrine\ORM\Query\Expr;
use Doctrine\ORM\QueryBuilder;

abstract class InterInput implements InputInterface
{
    private string $entityName;
    private string $fieldName;
    private array $fieldsParams;
    private QueryBuilderAdvance $qba;

    public function getEntityName(): string
    {
        return $this->entityName;
    }

    public function getFieldName(): string
    {
        return $this->fieldName;
    }

    public function setFieldName(string $fieldName): self
    {
        $this->fieldName = $fieldName;

        return $this;
    }

     public function getFieldsParams(): array
    {
        return $this->fieldsParams;
    }

    public function setFieldsParams(array $fieldsParams = []): self
    {
        $this->fieldsParams = $fieldsParams;

        return $this;
    }

    public function getQBA(): QueryBuilderAdvance
    {
        return $this->qba;
    }

    public function setQBA(QueryBuilderAdvance $qba): self
    {
        $this->qba = $qba;

        return $this;
    }

    public function getQB(): QueryBuilder
    {
        return $this->qba->getQB();
    }

    public function getExpr(): Expr
    {
        return $this->qba->getQB()->expr();
    }

    public function getAlias(): string
    {
        return $this->getQBA()->getAlias();
    }

    public function orm(): void
    {
    }

    public function elastic(): void
    {
    }
}
