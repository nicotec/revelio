<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance;

class SearchAdvance
{
    public function __construct(private ReactModule         $reactModule,
                                private QueryBuilderAdvance $queryBuilderAdvance,
    )
    {
    }

    public function createQueryBuilder(string $entityName, array $fields = []): void
    {
        $this->queryBuilderAdvance->setEntityname($entityName);

        foreach ($fields as $fieldName => $fieldsParams) {
            $first = $fieldsParams[0];

            $this->reactModule->getInputByName($first['type'])
                ->setFieldName($fieldName)
                ->setQBA($this->queryBuilderAdvance)
                ->setFieldsParams($fieldsParams)
                ->orm();
        }
    }

    public function count(): int
    {
        return $this->queryBuilderAdvance->count();
    }

    public function execute(int $page = 1, int $limit = 25): array
    {
        return $this->queryBuilderAdvance->paginator($page, $limit);
    }
}
