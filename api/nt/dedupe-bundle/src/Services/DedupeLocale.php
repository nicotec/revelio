<?php

namespace Nicotec\DedupeBundle\Services;

use Doctrine\Common\Collections\ArrayCollection;
use Exception;
use Nicotec\DedupeBundle\Calculation\Method\AbstractCalculation;
use Nicotec\DedupeBundle\Component\OptionsResolver;
use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Nicotec\DedupeBundle\Mapper\AbstractDedupeType;
use Nicotec\DedupeBundle\Mapper\AttributeMapper;
use Nicotec\DedupeBundle\Mapper\FusionMapper;
use Nicotec\DedupeBundle\Mapper\ModelConfig;
use Nicotec\DedupeBundle\Mapper\ProfileConfig;
use Nicotec\DedupeBundle\Mapper\ProfileMapper;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Calculation\AssemblyResult;
use Nicotec\DedupeBundle\Util\SimpleFunction;
use ReflectionClass;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\Form\FormFactoryInterface;

//use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class DedupeLocale
{
    private string $locale;
    private array $mappings;
    private string $rootModel;
    private string $calculation;
    private array $modelConfigs = [];

    public function __construct(private DedupeManager        $em,
                                private KernelInterface      $kernel,
//                                RequestStack $requestStack,
                                private TranslatorInterface  $translator,
                                private FormFactoryInterface $formFactory,
                                array                        $ntDedupeMappings,
                                string                       $ntDedupeRootModel,
                                string                       $ntDedupeCalculation,
                                string                       $ntDedupeLocale
    )
    {
        ini_set('memory_limit', '6000M');
        set_time_limit(0);

//        if ($request = $requestStack->getCurrentRequest()) {
        $this->locale = $ntDedupeLocale;
//        }

        $this->mappings = $ntDedupeMappings;
        $this->rootModel = $ntDedupeRootModel;
        $this->calculation = $ntDedupeCalculation;
    }

    public function getObjectManager(): DedupeManager
    {
        return $this->em;
    }

    private function initialize(?string $modelName = null): void
    {
        if (!isset($this->modelConfigs[$modelName]) || !$modelName) {
            $f = new Finder();
            $fs = new Filesystem();

            foreach ($this->mappings as $bundle => $prefix) {
                $bd = $bundle . '/' . $this->rootModel;
                $in = $this->kernel->getProjectDir() . '/' . $bd;

                if (!$fs->exists($in)) {
                    continue;
                }

                $f->in($in);

                if ($modelName) {
                    $f->name(ucfirst($modelName) . 'Model.php');
                } else {
                    $f->name('*Model.php');
                }

                /** @var $file SplFileInfo */
                foreach ($f->files() as $file) {
                    /** @var $modelClass AbstractDedupeType */
                    $rc = new ReflectionClass(str_replace('/', '\\', ($prefix ? $prefix . '/' : '') . $this->rootModel . '/' . $file->getBasename('.php')));
                    $modelClass = $rc->newInstance();

                    $or = new OptionsResolver();
                    $modelClass->configureOptions($or);
                    $modelClass->setDataManager($this->em, $or->getClass());

                    $am = new AttributeMapper($this->em, $or->getClass(), $this->translator, $or->getDomain(), $this->locale);
                    $modelClass->buildAttribute($am);

                    $fm = new FusionMapper($this->em, $or->getClass(), $this->translator, $or->getDomain(), $this->locale);
                    $modelClass->buildFusion($fm);
                    $fm->initialize();

                    $pm = new ProfileMapper($this->translator, $or->getDomain(), $this->locale);
                    $modelClass->buildProfile($pm);

                    try {
                        $or->isValid();
                    } catch (OptionsResolver\Exception\InvalidOptionsException $e) {
                        throw new Exception($e->getMessage() . ' in ' . get_class($modelClass));
                    }

                    $queries = new ArrayCollection();
                    $queryFunctions = $modelClass->getQueryFunctions();
                    if (is_array($queryFunctions)) {
                        /** @var $query SimpleFunction */
                        $a = 0;
                        foreach ($queryFunctions as $query) {
                            $trans = $this->translator->trans($query->getName(), [], $or->getDomain(), $this->locale);
                            $query->setTrans($trans);

//                            $queries->set($query->getName(), $query);
                            $queries->set($a++, $query);
                        }
                    }

                    $trans = $this->translator->trans($modelClass->getName() . '.name', [], $or->getDomain(), $this->locale);

                    $modelConfig = new ModelConfig();
                    $modelConfig->setName($modelClass->getName());
                    $modelConfig->setTrans($trans);
                    $modelConfig->setClass($or->getClass());
                    $modelConfig->setOptionsResolver($or);
                    $modelConfig->setProfileMapper($pm);
                    $modelConfig->setConfiguration($modelClass);
                    $modelConfig->setAttributes($am->getAttributes());
                    $modelConfig->setFusions($fm->getAttributes());
                    $modelConfig->setQuerys($queries);

                    $this->modelConfigs[$modelClass->getName()] = $modelConfig;
                }
            }
        }
    }

    /**
     * @return array|ModelConfig[]
     */
    public function getModelConfigs(): array
    {
        $this->initialize();

        return $this->modelConfigs;
    }

    public function getModelConfig(string $modelName): ModelConfig
    {
        $this->initialize($modelName);

        if (isset($this->modelConfigs[$modelName])) {
            return $this->modelConfigs[$modelName];
        }

        throw new Exception('model inconnu: ' . $modelName);
    }

    public function createProfileCustom(string $modelName): Profile
    {
        /** @var Profile $profile */
        $profile = $this->em->createModel(Profile::class);
        $profile->setSlug(bin2hex(random_bytes(20)));
        $profile->setName('NULL');
        $profile->setModelName($modelName);

        $this->em->persist($profile);
        $this->em->flush();

        return $profile;
    }

    public function getCalculation(int $profileId): AbstractCalculation
    {
        $profile = $this->getProfileById($profileId);

        $rc = new ReflectionClass($this->calculation);

        /** @var AbstractCalculation $calculation */
        $calculation = $rc->newInstance($this->em, $this->getModelConfig($profile->getModelName()), false, true);
        $calculation->setProfileId($profileId);

        return $calculation;
    }

    public function getProfileBy(string $modelName,
                                 string $queryName,
                                 string $profileName = null,
                                 ?array $firstAttributes = [],
                                 ?int   $percentSimilar = null,
                                 ?array $lastAttributes = [],
                                 ?int   $percentResultAuthorize = null,
                                 bool   $force = false): ?Profile
    {
        $modelConfig = $this->getModelConfig($modelName);

        if ($profileName) {
            /** @var $profileConfig ProfileConfig */
            $profileConfig = $modelConfig->getProfileMapper()->getProfileConfigs()->get($profileName);

            $firstAttributes = $profileConfig->getFirstAttributes();
            $percentSimilar = $profileConfig->getPercentSimilar();
            $lastAttributes = $profileConfig->getLastAttributes();
            $percentResultAuthorize = $profileConfig->getPercentResultAuthorize();
        }

        if (!$firstAttributes || !$percentSimilar || !$lastAttributes || !$percentResultAuthorize) {
            throw new Exception('Un paramètre au moins est incorrecte');
        }

        $rc = new ReflectionClass($this->calculation);

        /** @var AbstractCalculation $calculation */
        $calculation = $rc->newInstance($this->em, $modelConfig, $force);
        $calculation
            ->setQueryName($queryName)
            ->setFirstAttributes($firstAttributes, $percentSimilar)
            ->setLastAttributes($lastAttributes, $percentResultAuthorize)
            ->execute();

        return $calculation->getProfile();
    }

    public function getProfileById(string $profileId): Profile
    {
        return $this->em->find(Profile::class, $profileId);
    }

    /**
     * @return Profile[]
     */
    public function getProfileAll(): array
    {
        return $this->em->getRepository(Profile::class)->findAll();
    }

    public function removeProfileById(string $profileId): void
    {
        $profile = $this->em->find(Profile::class, $profileId);

        $this->em->remove($profile);
        $this->em->flush();
    }

    public function getAssemblyResult(string $profileId): AssemblyResult
    {
        $profile = $this->getProfileById($profileId);

        $modelConfig = $this->getModelConfig($profile->getModelName());

        $ar = new AssemblyResult($this->em, $profile, $modelConfig);

        return $ar;
    }

    public function movementAllReset(string $profileId): void
    {
        $profile = $this->getProfileById($profileId);

        $this->em->getRepository(Fusion::class)->updateResetType($profile);
    }

    public function movement(string $profileId, string $type, ?array $results = [], ?bool $isLockOff = false): void
    {
        if (false === in_array($type, ['y', 'n'])) {
            throw new Exception('Type non conforme: ' . $type);
        }

        $profile = $this->getProfileById($profileId);

        $this->em->getRepository(Fusion::class)
            ->updateValidType($profile, $type, $results, $isLockOff);
    }

    public function fusionByProfileId(string $profileId)
    {
        $modelConfig = $this->getModelConfig($this->getProfileById($profileId)->getModelName());
        $configuration = $modelConfig->getConfiguration();

        $configuration->preFusionEvent($this->getProfileById($profileId));

        $results = $this->getAssemblyResult($profileId)
            ->findFusionsByIsValid()
            ->getArrayResults();

        $this->em->getFusion()->executeFusion($this->getProfileById($profileId), $modelConfig, $results);

        $configuration->postFusionEvent($this->getProfileById($profileId));
    }
}
