<?php

namespace Nicotec\ShareholderBundle\Dedupe\Model;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\QueryBuilder;
use Nicotec\DedupeBundle\Component\OptionsResolver;
use Nicotec\DedupeBundle\Mapper\AbstractDedupeType;
use Nicotec\DedupeBundle\Mapper\AttributeMapper;
use Nicotec\DedupeBundle\Mapper\FusionMapper;
use Nicotec\DedupeBundle\Mapper\ProfileMapper;
use Nicotec\DedupeBundle\Util\SimpleFunction;
use Nicotec\ShareholderBundle\Entity\Tpi;

class TpiModel extends AbstractDedupeType
{
    public function buildAttribute(AttributeMapper $am):void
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

    public function buildFusion(FusionMapper $fm):void
    {
//        $fm
//            ->add('nbActionPorteur', $fm::typeAdd)
//            ->add('nbactionNom', $fm::typeAdd)
//            ->add('nbactionNom2', $fm::typeAdd)
//            ->add('nbactionNom3', $fm::typeAdd)
//            ->add('nbactionNom4', $fm::typeAdd)
//            ->add('nbactionNom5', $fm::typeAdd)
//            ->add('nbactionNom6', $fm::typeAdd)
//            ->add('nbactionNom7', $fm::typeAdd)
//            ->add('nbactionNom8', $fm::typeAdd)
//            ->add('nbactionNom9', $fm::typeAdd)
//            ->add('nbactionNom10', $fm::typeAdd)
//            ->add('nbactionNom11', $fm::typeAdd)
//            ->add('nbactionNom12', $fm::typeAdd)
//            ->add('nbactionNom13', $fm::typeAdd)
//            ->add('nbactionNom14', $fm::typeAdd)
//            ->add('nbactionNom15', $fm::typeAdd)
//            ->add('nbaction', $fm::typeAdd)
//            ->add('nbaction2', $fm::typeAdd)
//            ->add('nbaction3', $fm::typeAdd)
//            ->add('nbaction4', $fm::typeAdd)
//            ->add('nbaction5', $fm::typeAdd)
//            ->add('nbaction6', $fm::typeAdd)
//            ->add('nbaction7', $fm::typeAdd)
//            ->add('nbaction8', $fm::typeAdd)
//            ->add('nbaction9', $fm::typeAdd)
//            ->add('nbaction10', $fm::typeAdd)
//            ->add('nbaction11', $fm::typeAdd)
//            ->add('nbaction12', $fm::typeAdd)
//            ->add('nbaction13', $fm::typeAdd)
//            ->add('nbaction14', $fm::typeAdd)
//            ->add('nbaction15', $fm::typeAdd);
    }

    public function buildProfile(ProfileMapper $pm):void
    {
        $pm
            ->add('tpi.profile.personne', [
                'nom', 'prenom', 'codePostal',
            ], 100, [
                'adresse', 'adresse2', 'adresse3', 'adresse4', 'ville',
            ], 30)
            ->add('tpi.profile.email', ['email'], 100, ['email'], 30)
            ->add('tpi.profile.foyer', ['nom', 'codePostal', 'ville',], 100, ['nom', 'codePostal', 'ville',], 100);
    }

    public function getQueryFunctions(): array
    {
        return [
            new SimpleFunction('tpi.query.all', [$this, 'queryAll']),
            new SimpleFunction('tpi.query.nofoyer', [$this, 'queryNofoyer']),
        ];
    }

    public function queryAll():QueryBuilder
    {
        /** @var EntityManager $om */
        $om = $this->getObjectManager();

        $qb = $om->getRepository($this->getClass())->createQueryBuilder('a');
//            ->setMaxResults(15000)
//            ->andWhere('a.id > 124400 AND a.id < 124500')
//            ->andWhere('a.' . self::DEDUPE_IS_DISABLE . ' = :dedupeIsDisable')
//            ->setParameter('dedupeIsDisable', false)
        $qb->andWhere('a.nom != \'\' AND a.nom IS NOT NULL');
        $qb->andWhere('a.prenom != \'\' AND a.prenom IS NOT NULL');

        return $qb;
    }

    public function queryNofoyer():QueryBuilder
    {
        $qb = $this->queryAll();
//        $qb->andWhere('a.id > 20000');
//        $qb->setMaxResults('20000')
        $qb->andWhere('a.foyer IS NULL');
        $qb->andWhere('a.codePostal != \'\' AND a.codePostal IS NOT NULL');
        $qb->andWhere('a.adresse3 != \'\' AND a.adresse3 IS NOT NULL');

        return $qb;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class'              => Tpi::class,
            'translation_domain' => 'dedupe',
            'attribute_update'   => 'updated',
            'attribute_create'   => 'created',
        ]);
    }
}
