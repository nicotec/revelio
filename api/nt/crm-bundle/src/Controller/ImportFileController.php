<?php

namespace Nicotec\CrmBundle\Controller;

//use AppBundle\Controller\Traits\AdminControllerTrait;
//use AppBundle\Import\ImportFile;
//use AppBundle\Util\UploadedFileSecu;
//use Bo\AdminBundle\Entity\HistoImport;
//use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
//use Symfony\Component\Intl\Countries;
//use Symfony\Component\Intl\Languages;
//use Symfony\Component\Routing\Annotation\Route;
//use SplFileInfo;
//use Symfony\Component\Finder\Finder;
//use Symfony\Component\HttpFoundation\File\File;
//use Symfony\Component\HttpFoundation\JsonResponse;
//use Symfony\Component\HttpFoundation\Request;
//use Symfony\Component\HttpFoundation\Response;
//use UnexpectedValueException;

/**
 * @deprecated
 */
class ImportFileController extends AbstractController
{
//    use AdminControllerTrait;
//
//    const TWIG_PREFIXE = 'BoAdminBundle:Import:';
//
//    /**
//     * Service initialization
//     * @return ImportFile
//     */
//    private function getImportFile($codeCache = false)
//    {
//        $dirImport = $this->get('kernel')->getProjectDir() . '/public/uploads/'
//            . $this->getParameter('client_name') . '/imports';
//
//        /* @var $importFile ImportFile */
//        $importFile = $this->get('fdm.import.file');
//        $importFile->setPathImport($dirImport);
//
//        if ($codeCache) {
//            $importFile->loadFile($codeCache);
//        }
//
//        return $importFile;
//    }
//
//    /**
//     * @Route("/import/index/{fc}", name="admin.import.index")
//     */
//    public function indexAction(Request $request, $fc)
//    {
//        return new JsonResponse([
//            'fc'    => $fc,
//            'title' => 'Importer',
//            'html'  => $this->renderView(self::TWIG_PREFIXE . 'indexImport.html.twig', [
//                'filesWaiting' => $this->filesWaitingAction($request, $fc, false),
//                'fc'           => $fc,
//            ]),
//        ]);
//    }
//
//    /**
//     * Tableau des fichiers en attende d'importation
//     *
//     * @Route("/import/files-waiting/{fc}", name="admin.import.filesWaiting", options={"expose"=true})
//     */
//    public function filesWaitingAction(Request $request, $fc, $isRefresh = true)
//    {
//        $em = $this->getDoctrine()->getManager();
//        $importFile = $this->getImportFile();
//
//        //insertion automatique avec les fichiers envoyés en ftp
//        /* @var $finderFile SplFileInfo */
//        $finder = new Finder();
//        $finder->in($importFile->getDirImport($fc . '/tmp'));
//        $finder->depth('< 1');
//        foreach ($finder->files() as $finderFile) {
//            $histoImport = $em->getRepository('BoAdminBundle:HistoImport')->findOneBy([
//                'formConfSlug' => $fc,
//                'size'         => $finderFile->getSize(),
//                'filename'     => $finderFile->getFilename(),
//            ]);
//
//            if ($histoImport) {
//                $this->addFlash('error', 'Attention un fichier portant le même nom existe déjà: <b>' . $finderFile->getFilename() . '</b>');
//            } else {
//                if ($finderFile->getExtension() == 'csv') {
//                    $file = new File($finderFile->getPathname());
//                    $finderFile = $file->move($importFile->getDirImport($fc), $file->getFilename());
//
//                    $this->importFileInBase($finderFile, $fc);
//                } else {
//                    $this->addFlash('error', 'Le fichier n a pas la bonne extension: <b>' . $finderFile->getFilename() . '</b>');
//                }
//            }
//        }
//
//        $histoImports = $em->getRepository('BoAdminBundle:HistoImport')->findByFormConfSlug($fc);
//
//        $renderView = $this->renderView(self::TWIG_PREFIXE . 'filesWaiting.html.twig', [
//            'histoImports' => $histoImports,
//        ]);
//
//        if (!$isRefresh) {
//            return $renderView;
//        } else {
//            return new JsonResponse([
//                'html' => $renderView,
//            ]);
//        }
//    }
//
//    /**
//     * @Route("/import/upload/{fc}", name="admin.import.upload", options={"expose"=true})
//     */
//    public function uploadAction(Request $request, $fc)
//    {
//        $rootDirClient = $this->get('kernel')->getProjectDir() . '/public/uploads/' . $this->getUser()->getClient()->getSlug();
//
//        $ufs = new UploadedFileSecu($this->get('mailer'), $this->getParameter('email_support'));
//        $ufs->setLimitAllowedExtensions(['csv']);
//        $ufs->setDirSizeLimit($rootDirClient, 20480);
//        $ufs->setFileSizeLimit(100);
//        $ufs->ini($request->files->getIterator()->current());
//
//        if ($file = $ufs->move($this->getImportFile()->getDirImport($fc))) {
//            $this->importFileInBase($file, $fc, $ufs->getFilterName());
//
//            $this->addFlash('success', 'Fichier importé avec succès');
//        }
//
//        return new JsonResponse([
//            'statusCode' => $ufs->getStatusCode(),
//            'statusInfo' => $ufs->getStatusInfo(),
//        ]);
//    }
//
//    private function importFileInBase(SplFileInfo $file, $fc, $name = false)
//    {
//        //@todo utiliser $cache = new FilesystemAdapter();
//
//        $em = $this->getDoctrine()->getManager();
//        $size = $file->getSize();
//
//        $codeCache = bin2hex(random_bytes(10));
//
//        $histoImport = new HistoImport();
//        $em->persist($histoImport);
//        $histoImport->setFormConfSlug($fc);
//        $histoImport->setName($name);
//        $histoImport->setFilename($file->getFilename());
//        $histoImport->setSize($size);
//        //code de traitement -> utiliser pour retrouver la sauvegarde des étapes avant l'intégration final
//        $histoImport->setCode($codeCache);
//
//        //$fc pris en compte automatiquement
//        $importFile = $this->getImportFile();
//
//        $search = $this->getSearch(false)->setConfigure($fc);
//        $entityClassname = $search->getResultBuilder()->getQueryBuilder()->getRootEntities()[0];
//        $filename = $importFile->getDirImport($fc) . '/' . $histoImport->getFilename();
//
//        $importFile->ini($filename, $entityClassname, $codeCache);
//
//        $importFile->addConfig('fc', $fc);
//        $importFile->addConfig('slug', $search->getFormConf()->getSlug());
//        //@todo $importFile->addConfig('qbSerialize', serialize($qb));
//
//        $em->flush();
//
//        $result = $importFile->loadFile($codeCache);
//        $histoImport->setNbRows($result['nbRows']);
//
//        $em->flush();
//    }
//
//    /**
//     * @Route("/import/file-reset/{codeCache}", name="admin.import.fileReset", options={"expose"=true})
//     */
//    public function fileResetAction(Request $request, $codeCache)
//    {
//        $em = $this->getDoctrine()->getManager();
//        $isDelete = $request->get('del') ? true : false;
//
//        $histoImport = $em->getRepository('BoAdminBundle:HistoImport')->findOneByCode($codeCache);
//        $fc = $histoImport->getFormConfSlug();
//
//        try {
//            $importFile = $this->getImportFile($codeCache);
//        } catch (Exception $exc) {
//            $em->remove($histoImport);
//            $em->flush();
//
//            return $this->filesWaitingAction($request, $fc);
//        } catch (UnexpectedValueException $exc) {
//            $em->remove($histoImport);
//            $em->flush();
//
//            return $this->filesWaitingAction($request, $fc);
//        }
//
//        if ($isDelete) {
//            $em->remove($histoImport);
//            $em->flush();
//        }
//
//        $importFile->resetCache($isDelete);
//
//        return $this->filesWaitingAction($request, $fc);
//    }
//
//    /**
//     * @Route("/import/options/{codeCache}", name="admin.import.options", options={"expose"=true})
//     */
//    public function optionsAction($codeCache)
//    {
//        $em = $this->getDoctrine()->getManager();
//        $importFile = $this->getImportFile($codeCache);
//
//        $histoImport = $em->getRepository('BoAdminBundle:HistoImport')->findOneBy([
//            'code' => $codeCache,
//        ]);
//
//        return new JsonResponse([
//            'html' => $this->renderView(self::TWIG_PREFIXE . 'options.html.twig', [
//                'histoImport' => $histoImport,
//                'importType'  => $importFile->getConfig('importType'),
//            ]),
//        ]);
//    }
//
//    /**
//     * @Route("/import/update-option/{codeCache}", name="admin.import.updateOptions", options={"expose"=true})
//     */
//    public function updateOptionsAction(Request $request, $codeCache)
//    {
//        $importFile = $this->getImportFile($codeCache);
//        $importFile->addConfig($request->get('key'), $request->get('value'));
//
//        return new JsonResponse([
//            'success' => true,
//        ]);
//    }
//
//    /**
//     * @Route("/import/association/{codeCache}", name="admin.import.association", options={"expose"=true})
//     */
//    public function associationAction(Request $request, $codeCache)
//    {
//        $em = $this->getDoctrine()->getManager();
//        $emConfig = $this->getDoctrineManagerConfig();
//        $expr = $emConfig->getExpressionBuilder();
//        $expr->count('a.id');
//
//        $importType = $request->get('importType');
//        $importFile = $this->getImportFile($codeCache);
//        $importFile->addConfig('importType', $importType);
//
//        $formConf = $emConfig->getRepository('BoSuperBundle:FormConf')->find($importFile->getConfig('fc'));
//
//        /**
//         * construction du array par rapport aux champs du formulaire
//         * @todo faire en sorte qu'on se base directement sur l'entité Doctrine (et aussi pour les types)
//         * doctrine.yml
//         *      mapping_types:
//         *           zipcode: string
//         */
//        $champDisponibles = $emConfig->getRepository('BoSuperBundle:FormChamp')->getChampDisponibles($formConf);
//
//        $iniColumnsGenerals['id'] = [
//            'name'     => 'id',
//            'attribut' => 'id',
//            'type'     => 'id',
//        ];
//
//        foreach ($champDisponibles as $champDisponible) {
//            $type = $champDisponible['formChampType']['nom'];
//            $attribut = $champDisponible['champ'];
//            $nom = $champDisponible['formChampPositions'][0]['title'];
//
//            $iniColumnsGenerals[$attribut] = [
//                'name'     => $nom,
//                'attribut' => $attribut,
//                'type'     => $type,
//            ];
//        }
//
//        $importFile->setIniColumnsGenerals($iniColumnsGenerals);
//
//        $histoImport = $em->getRepository('BoAdminBundle:HistoImport')->findOneBy([
//            'code' => $codeCache,
//        ]);
//
//        return new JsonResponse([
//            'html' => $this->renderView(self::TWIG_PREFIXE . 'association.html.twig', [
//                'codeCache'          => $codeCache,
//                'histoImport'        => $histoImport,
//                'importType'         => $importType,
//                'fileColumns'        => $importFile->getFileColumnsIntiales(),
//                'extraits'           => $importFile->getFixtureFileDataInitiales(20, false),
//                'iniColumnsGenerals' => $iniColumnsGenerals,
//                'iniColumnsAssocs'   => $importFile->getIniColumnsAssocs(false),
//                'iniColumnsFilters'  => $importFile->getIniColumnsFilters(false),
//                'iniColumnId'        => $importFile->getIniColumnId(false),
//            ]),
//        ]);
//    }
//
//    /**
//     * @Route("/import/update-association/{codeCache}/{next}", name="admin.import.updateAssociation", options={"expose"=true})
//     */
//    public function updateAssociationAction(Request $request, $codeCache, $next)
//    {
////        echo '--' . $request->get('keyColumnId');
////        die;
//        $importFile = $this->getImportFile($codeCache);
//        $importFile->setAssociation($request->get('iniColumnsAssocs'), $request->get('iniEntityAttributs', []), $request->get('iniManyIds', []), $request->get('keyColumnId'));
//
//        if ($next) {
//            return $this->questionsAction($codeCache);
//        } else {
//            return new JsonResponse([
//                'success' => true,
//                'message' => 'Associations des champs enregistrées',
//            ]);
//        }
//    }
//
//    /**
//     * @Route("/import/entity/{codeCache}/{key}/{attribut}", name="admin.import.entity", options={"expose"=true})
//     */
//    public function entityAction($codeCache, $key, $attribut)
//    {
//        $em = $this->getDoctrine()->getManager();
//
//        $importFile = $this->getImportFile($codeCache);
//
//        $relationNamespace = $em->getClassMetadata('BoAdminBundle:' . $importFile->getConfig('entityName'))->getAssociationTargetClass($attribut);
//        $fieldMappings = $em->getClassMetadata($relationNamespace)->fieldMappings;
//
//        $toStringName = false;
//        if (method_exists($relationNamespace, 'fieldsToString')) {
//            $toStringName = $relationNamespace::fieldsToString()[0];
//        }
//        $isPredefini = ($toStringName) ? true : false;
//
//        return new JsonResponse([
//            'isPredefini' => $isPredefini,
//            'html'        => $this->renderView(self::TWIG_PREFIXE . 'entity.html.twig', [
//                'key'           => $key,
//                'fieldMappings' => $fieldMappings,
//                'toStringName'  => $toStringName,
//            ]),
//        ]);
//    }
//
//    /**
//     * @Route("/import/many/{codeCache}/{key}/{attribut}", name="admin.import.many", options={"expose"=true})
//     */
//    public function manyAction($codeCache, $key, $attribut)
//    {
//        $em = $this->getDoctrine()->getManager();
//
//        $importFile = $this->getImportFile($codeCache);
//
//        //@exemple: instance de RelEventDateinsti (enleve le "s" de la relation)
//        $relationNamespace = $importFile->getEntityNamespacePrefix() . substr(ucfirst($attribut), 0, -1);
//        $entityMany = new $relationNamespace();
//        $entities = $em->getRepository($importFile->getEntityNamespacePrefix() . ucfirst($entityMany->getEntityRightName()))->findAll();
//
//        return new JsonResponse([
//            'html' => $this->renderView(self::TWIG_PREFIXE . 'many.html.twig', [
//                'key'      => $key,
//                'entities' => $entities,
//            ]),
//        ]);
//    }
//
//    /**
//     * @Route("/import/questions/{codeCache}/{page}/{link}", name="admin.import.questions", options={"expose"=true})
//     */
//    public function questionsAction($codeCache, $page = 1, $link = 20)
//    {
//        $importFile = $this->getImportFile($codeCache);
//        $importFile->generateFileDataFilters();
//        $questions = $importFile->findQuestionsByType(/* $type, */
//            $page, $link);
////        var_dump($questions);
//
//        $lettres = [];
//        $a = 'A';
//        for ($i = 0; $i < 48; $i++) {
//            $lettres[] = $a;
//
//            $a++;
//        }
//
//        return new JsonResponse([
//            'html' => $this->renderView(self::TWIG_PREFIXE . 'questions.html.twig', [
//                'lettres'           => $lettres,
//                'addAbscisseExcel'  => 1,
//                'questions'         => $questions, //pagerfanta
//                'countryNames'      => Countries::getNames(),
//                'languageNames'     => Languages::getNames(),
//                'manyToOneDatas'    => $importFile->getManyToOneDatas(),
//                'iniColumnsFilters' => $importFile->getIniColumnsFilters(),
//            ]),
//        ]);
//    }
//
//    /**
//     * @Route("/import/update-question/{codeCache}/{type}/{keyMd5}", name="admin.import.updateQuestion", options={"expose"=true})
//     */
//    public function updateQuestionAction(Request $request, $codeCache, $type, $keyMd5)
//    {
//        $importFile = $this->getImportFile($codeCache);
//
//        if ($request->request->has('response')) {
//            $importFile->updateQuestionResponse($type, $keyMd5, $request->get('response'));
//        } else {
//            $importFile->updateQuestionPassMode($type, $keyMd5, $request->get('passMode'));
//        }
//
//        return new JsonResponse([
//            'success' => true,
//        ]);
//    }
//
//    /**
//     * @Route("/import/evaluation/{codeCache}", name="admin.import.evaluation", options={"expose"=true})
//     */
//    public function evaluationAction($codeCache)
//    {
//        $importFile = $this->getImportFile($codeCache);
////        if ($importFile->getIniColumnId() === false) {
////            $importFile->similarite(['nom', 'prenom']);
////        }
////        die('uu');
//
//        return new JsonResponse([
//            'html' => $this->renderView(self::TWIG_PREFIXE . 'evaluation.html.twig', [
//                'codeCache'   => $codeCache,
//                'rapport'     => $importFile->getRapport(),
//                'importType'  => $importFile->getConfig('importType'),
//                'iniColumnId' => $importFile->getIniColumnId(),
//            ]),
//        ]);
//    }
//
//    /**
//     * @Route("/import/download-file-filter/{codeCache}", name="admin.import.downloadFileFilter", options={"expose"=true})
//     */
//    public function downloadFileFilterAction($codeCache)
//    {
//        $importFile = $this->getImportFile($codeCache);
//
//        $filename = preg_replace("/[^A-Za-z0-9_.]/", "", $importFile->getConfig('filename'));
//
//        \header('Content-Type: application/csv');
//        \header('Content-Disposition: attachement; filename="evo_' . $filename . '"');
//
//        echo $importFile->getContentCsvFilterDatas();
//        exit();
//    }
//
//    /**
//     * @Route("/import/importer/{codeCache}", name="admin.import.importer", options={"expose"=true})
//     */
//    public function importerAction($codeCache)
//    {
//        $em = $this->getDoctrine()->getManager();
//
//        /* @var $histoImport HistoImport */
//        $histoImport = $em->getRepository('BoAdminBundle:HistoImport')->findOneBy([
//            'code' => $codeCache,
//        ]);
//
//        if ($histoImport) {
//            if (!$histoImport->getIsImportOk()) {
//                $importFile = $this->getImportFile($codeCache);
//                $rapport = $importFile->importer();
//
//                //clear dont on reload
//                $histoImport = $em->getRepository('BoAdminBundle:HistoImport')->findOneBy([
//                    'code' => $codeCache,
//                ]);
//                $histoImport->setIsImportOk(true);
//                $em->flush();
//
//                return new Response($rapport);
//            }
//        }
//
//        return new Response("Import déjà effectué");
//    }
}
