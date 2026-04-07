<?php

namespace Nicotec\ShareholderBundle\Dedupe\Model;

use Doctrine\DBAL\Query\QueryBuilder;
use Nicotec\DedupeBundle\Component\OptionsResolver;
use Nicotec\DedupeBundle\Mapper\AbstractDedupeType;
use Nicotec\DedupeBundle\Mapper\AttributeMapper;
use Nicotec\DedupeBundle\Mapper\FusionMapper;
use Nicotec\DedupeBundle\Mapper\ProfileMapper;
use Nicotec\DedupeBundle\Util\SimpleFunction;
use Nicotec\ShareholderBundle\Entity\Analyst;

class AnalystModel extends AbstractDedupeType
{
    public function buildAttribute(AttributeMapper $am): void
    {
        $am
            ->add('firstname', null, [
                'label' => 'nom',
            ])
            ->add('lastname')
//            ->add('civility', null, [
//                'coefficient' => 0.4,
//            ])
            ->add('email', null, [
                'required' => true,
            ])
            ->add('addressStreet', null, [
                'coefficient' => 1,
            ])
            ->add('addressPlace', null, [
                'coefficient' => 0.2,
            ])
            ->add('addressFloorDoor', null, [
                'coefficient' => 0.2,
            ])
            ->add('addressBuilding', null, [
                'coefficient' => 0.2,
            ])
            ->add('addressCity', null, [
                'coefficient' => 0.2,
            ])
            ->add('addressZipcode', null, [
                'coefficient' => 0.2,
            ])
            ->add('country', null, [
                'coefficient' => 0.2,
            ]);
    }

    public function buildFusion(FusionMapper $fm): void
    {
//        $fm
//            ->add('relEventDateInstis', $fm::typeCollection, [
//                'dedupe_model' => 'eventDate',
//            ])
//            ->add('relContactPros', $fm::typeCollection, [
//                'dedupe_model' => 'contactPro',
//            ]);
    }

    public function buildProfile(ProfileMapper $pm): void
    {
        $pm
            ->add('analyste.profile.personne', ['nom', 'prenom', 'codePostal',], 100, ['adresse', 'adresse2', 'adresse3', 'adresse4', 'ville',], 50);
    }

    public function getQueryFunctions(): array
    {
        return [
            new SimpleFunction('analyste.query.all', [$this, 'queryAnalyste']),
        ];
    }

    public function queryAnalyste(): QueryBuilder
    {
        $om = $this->getObjectManager();

        $qb = $om->getRepository($this->getClass())->createQueryBuilder('a')
            ->andWhere('a.isCorbeille = 0');
//            ->andWhere('a.' . self::DEDUPE_IS_DISABLE . ' = :dedupeIsDisable')
//            ->setParameter('dedupeIsDisable', false)

        return $qb;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class'              => Analyst::class,
            'translation_domain' => 'dedupe',
            'attribute_update'   => 'updated',
            'attribute_create'   => 'created',
            'attribute_basket'   => 'isCorbeille',
        ]);
    }
}
