<?php

namespace Nicotec\CrmBundle\Controller;

use Nicotec\CrmBundle\Core\SearchAdvance\SchemaDoctrine;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntcrm-schema', name: 'schema_')]
class SchemaController extends AbstractController
{
    /** @todo */
    #[Route('/fields/{classNameEncode}', name: 'fields', methods: ['GET'])]
    public function fields(SchemaDoctrine $schemaDoctrine, string $classNameEncode): JsonResponse
    {
        $all = $schemaDoctrine->byEntityClass('Nicotec\ShareholderBundle\Entity\Shareholder');
//        $all = $schemaDoctrine->byEntityClass($classNameEncode);

        return $this->json($all);
    }
}
