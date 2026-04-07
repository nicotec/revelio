<?php

namespace Nicotec\DedupeBundle\Mapper;

use Doctrine\Persistence\ObjectManager;
use Nicotec\DedupeBundle\Component\OptionsResolver;
use Nicotec\DedupeBundle\Manager\DedupeManager;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Util\Normalize;
use Nicotec\DedupeBundle\Util\SimpleFunction;

abstract class AbstractDedupeType
{
    const DEDUPE_IS_DISABLE = 'dedupeIsDisable';

    private ObjectManager $objectManager;
    private string $class;

    public function buildAttribute(AttributeMapper $am): void
    {
    }

    public function buildFusion(FusionMapper $fm): void
    {
    }

    public function buildProfile(ProfileMapper $pm): void
    {
    }

    /**
     * @return SimpleFunction[]
     */
    public function getQueryFunctions(): array
    {
        return [];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
    }

    /**
     * Event juste après la détection des doublons
     */
    public function postDetectEvent(Profile $profile): void
    {
    }

    /**
     * Event juste avant la fusion des doublons
     */
    public function preFusionEvent(Profile $profile): void
    {
    }

    /**
     * Event juste après la fusion des doublons
     */
    public function postFusionEvent(Profile $profile): void
    {
    }

    public function setDataManager(DedupeManager $objectManager, string $class): void
    {
        $this->objectManager = $objectManager;
        $this->class = $class;
    }

    public function getObjectManager(): ObjectManager|DedupeManager
    {
        return $this->objectManager;
    }

    public function getClass(): string
    {
        return $this->class;
    }

    /**
     * Renvoie le préfixe du nom du bloc du modèle.
     *
     * Enlève le suffix "Model" (e.g. "ActionnaireModel" => "actionnaire").
     *
     * return nom du model dans la configuration yaml
     */
    public function getName(): string
    {
        return Normalize::fqcnToBlockPrefix(get_called_class());
    }
}
