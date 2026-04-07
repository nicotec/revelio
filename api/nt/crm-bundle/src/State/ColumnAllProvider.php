<?php

namespace Nicotec\CrmBundle\State;

use ApiPlatform\JsonSchema\SchemaFactoryInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\Inflector\Inflector;
use Doctrine\Inflector\InflectorFactory;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\CrmBundle\Entity\MachineLearning;
use Nicotec\CrmBundle\Entity\State\Column;
use Nicotec\CrmBundle\Entity\State\ColumnAll;
use Nicotec\CrmBundle\Services\GenerateEntityCrud;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\Security\Core\User\UserInterface;

class ColumnAllProvider implements ProviderInterface
{
    private Inflector $inflectorFactory;
    private ?UserInterface $user;

    public function __construct(private readonly EntityManagerInterface $em,
                                private readonly GenerateEntityCrud     $generateEntityCrud,
                                private readonly SchemaFactoryInterface $schemaFactory,
                                Security                                $security,
    )
    {
        $this->inflectorFactory = InflectorFactory::create()->build();
        $this->user = $security->getUser();
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ColumnAll
    {
//        var_dump($context);
//        die;
        $columnAll = new ColumnAll();
        $columnAll->id = 'id';
        $columnAll->route = $context['filters']['rn'];

        if (str_starts_with($columnAll->route, 'ntsh-')) {
            $columnAll->name = $this->inflectorFactory->singularize(Container::camelize(ucfirst(str_replace('ntsh-', '', $context['filters']['rn']))));
//            $columnAll->name = str_replace('ntsh-', '', $context['filters']['rn']);
            $columnAll->namespace = 'Nicotec\ShareholderBundle\Entity\\' . $columnAll->name;
        }

        $this->setData($columnAll);

        return $columnAll;
    }

    private function setData(ColumnAll $columnAll): ColumnAll
    {
        $columnsOrder = null;
        $results = $this->em->getRepository(MachineLearning::class)->findByOrder($this->user, $columnAll->route, 'orderColumns', 1);
        if ($results->getIsResults()) {
            $columnsOrder = $results->findFirstResult()->getElementsFlip();
        }

        $cm = $this->em->getClassMetadata($columnAll->namespace);

        $columnAll->defaultSortedDataField = 'idOld';

        $column = new Column();
        $column->field = '_actions';
        $column->type = null;
        $column->resizable = false;
        $column->sortable = false;
        $column->hideable = false;
        $column->disableReorder = true;
        $column->headerName = '';
        $column->headerClassName = 'super-app-theme--header';
        $column->headerAlign = 'center';
        $column->cellClassName = 'super-app-theme--cell';
        $column->width = 90;
        $column->align = 'center';
        $column->renderCell = '_actions';

        $a = 1000;
        $rcs = [];
        $rcs[] = $column;


        foreach ($cm->getFieldNames() as $fieldName) {
            $fm = $cm->getFieldMapping($fieldName);

            $hide = in_array($fieldName, ['id', 'idOld']);

            $column = new Column();
            $column->hide = $hide;
            $column->field = $fieldName;
            $column->type = $this->getType($fieldName, $fm['type']);
            $column->resizable = true;
            $column->sortable = true;
            $column->hideable = true;
            $column->headerName = $fieldName;
            $column->headerClassName = 'super-app-theme--header';
            $column->headerAlign = 'left';
            $column->cellClassName = 'super-app-theme--cell';
            $column->minWidth = (strlen($fieldName) * 5) + 10;
            $column->align = 'left';
            $column->renderCell = null;

            $num = $columnsOrder[$fieldName] ?? $a++;

            $rcs[$num] = $column;
//            $rcs[] = $column;
        }

        foreach ($cm->getAssociationMappings() as $am) {
            $fieldName = $am['fieldName'];
            $targetEntity = $am['targetEntity'];

            $column = new Column();
            $column->field = $fieldName;
            $column->type = isset($am['joinColumns']) ? 'manyToOne' : 'oneToMany';
            $column->targetEntityUrl = $this->generateEntityCrud->routeApi($am['targetEntity']);
            $column->toStringField = $targetEntity::TO_STRING_FIELD ?? 'id';
            $column->associationMappings = $am;
            $column->headerClassName = 'super-app-theme--header';

//            $column->headerName = $am;
////            $column->sort = true;
//            $column->formatter = $am;
//
//            $rcs[] = $column;
            $num = $columnsOrder[$fieldName] ?? $a++;

            $rcs[$num] = $column;
        }

        ksort($rcs);
        $columnAll->columns = array_values($rcs);

        return $columnAll;
    }

    /**
     * @todo isFilterOk
     */
    private function getType(string $fieldName, string $typeOrigin = ''): string
    {
        if (in_array($fieldName, ['language', 'country', 'email', 'geoLatitude'])) {
            return $fieldName;
        }

        return $typeOrigin;
    }
}
