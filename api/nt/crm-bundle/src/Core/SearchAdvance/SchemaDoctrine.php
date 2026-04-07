<?php

namespace Nicotec\CrmBundle\Core\SearchAdvance;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadataInfo;
use Nicotec\CrmBundle\Entity\MachineLearning;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class SchemaDoctrine
{
//    const InputTypeReact = [
//        'TextInput',
//        'IntegerInput',
//        'SelectInput',
//        'DateInput',
//        'LocalisationInput',
//    ];

    private string $entityClass;
    private ?UserInterface $user;

    public function __construct(private readonly EntityManagerInterface $em,
                                private readonly TranslatorInterface    $translator,
                                Security                                $security,
    )
    {
        $this->user = $security->getUser();
    }

    public function byEntityClass($className): array
    {
        //$tableName = str_replace('\\\\', '\\', $tableName);
//        $this->entityClass = base64_decode($className);
        $this->entityClass = ($className);

        //$className = $this->entityNamespace . '\Entity\\' . ucfirst($tableName);
        //$cm = $this->em->getClassMetadata($className);

        $cm = $this->em->getClassMetadata($this->entityClass);

        return [
//            'getAssociationMapping_civility' => $cm->getAssociationMapping('civility'),
//            'getFieldName_firstname' => $cm->getFieldName('firstname'),
//            'getMetadataValue_firstname' => $cm->getMetadataValue('firstname'),
//            'getName' => $cm->getName(),
//            'getFieldNames' => $cm->getFieldNames(),
//            'fieldMappings'          => array_values($cm->fieldMappings),
            'fieldMappings' => $this->exportFieldMappingsReact($cm),
            'getAssociationMappings' => $cm->getAssociationMappings(),
            'getAssociationNames' => $cm->getAssociationNames(),
            'getIdentifier' => $cm->getIdentifier(),
            'allFieldsReference' => array_keys($cm->fieldMappings),
//            'getReflectionProperties' => $cm->getReflectionProperties(),
        ];
    }

    private function exportFieldMappingsReact(ClassMetadataInfo $cm): array
    {
        $fields = $cm->fieldMappings;

        //location
        foreach (FieldsInfo::filterLocations() as $filterLocation) {
            $fieldLatitude = $filterLocation['latitude'];
            $fieldLongitude = $filterLocation['longitude'];

            if (isset($fields[$fieldLatitude]) && isset($fields[$fieldLongitude])) {
                $fields[$fieldLatitude]['fieldName'] = 'location';
                $fields[$fieldLatitude]['type'] = 'location';

                $fieldOrigin = $fields[$fieldLatitude];

                unset($fields[$fieldLatitude]);
                unset($fields[$fieldLongitude]);
                $fields['location'] = $fieldOrigin;
            }
        }

        //translation
        foreach ($fields as $fieldName => $field) {
            $fields[$fieldName]['name'] = $this->translator->trans($field['fieldName'], [], 'crm');
        }

        foreach ($fields as $fieldName => $field) {
            $type = $field['type'];

            $fields[$fieldName]['react'] = match ($type) {
                'string' => ReactModule::StringInput,
                'text' => ReactModule::TextInput,
                'boolean' => ReactModule::BooleanInput,
                'integer' => ReactModule::IntegerInput,
                'datetime' => ReactModule::DatetimeInput,
                'location' => ReactModule::LocationInput,
                default => ReactModule::UndefinedField . ': ' . $type,
            };
        }

        //order alphabetic
        $names = array_column($fields, 'name');
        array_multisort($names, SORT_ASC, $fields);

        //<<<MachineLearning
        $slug = '|searchAdvanced|' . $this->entityClass . '|field|';

        /** @var MachineLearning[] $mns */
        $mns = [];
        $results = $this->em->getRepository(MachineLearning::class)->findByOrder($this->user, $slug);

        if ($results->getIsResults()) {
            $mns = $results->getResults();
        }

        foreach ($mns as $index => $mn) {
            $fieldName = substr(strrchr($mn->getSlug(), "|"), 1);
            if (isset($fields[$fieldName])) {
                $save = $fields[$fieldName];
                unset($fields[$fieldName]);
                array_unshift($fields, $save);
            }
        }
        //>>>MachineLearning

        //experimental add data
        $fields = $this->addData($fields);

        return array_values($fields);
    }

    private function getMachineLearning($fields)
    {

    }

    private function addData(array $fields = []): array
    {
        return array_merge_recursive($fields, $this->data()['fields']);
    }

    private function data()
    {
        return [
            'name' => 'ma 1ère recherche',
            'fields' => [
                'firstname' => [
                    'value' => [
                        'nico', 'pierre'
                    ],
                ],
            ],
        ];
    }
}
