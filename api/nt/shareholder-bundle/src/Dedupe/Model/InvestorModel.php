<?php

namespace Nicotec\ShareholderBundle\Dedupe\Model;

use Doctrine\ORM\QueryBuilder;
use Nicotec\DedupeBundle\Component\OptionsResolver;
use Nicotec\DedupeBundle\Mapper\AbstractDedupeType;
use Nicotec\DedupeBundle\Mapper\AttributeMapper;
use Nicotec\DedupeBundle\Mapper\FusionMapper;
use Nicotec\DedupeBundle\Mapper\ProfileMapper;
use Nicotec\DedupeBundle\Util\SimpleFunction;
use Nicotec\ShareholderBundle\Entity\Investor;

class InvestorModel extends AbstractDedupeType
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
//            ->add('relEventDateInstis', $fm::typeCollection, [
//                'dedupe_model' => 'eventDate',
//            ])
//            ->add('relInstiTypedocs', $fm::typeCollection, [
//                'dedupe_model' => 'typeDocInsti',
//            ]);
    }

    public function buildProfile(ProfileMapper $pm):void
    {
        $pm
            ->add('investisseur.profile.entreprise', ['societeInfo',], 100, ['adresse', 'adresse2', 'adresse3', 'adresse4', 'codePostal', 'ville',], 0)
            ->add('investisseur.profile.personne', ['nom', 'prenom', 'codePostal',], 100, ['adresse', 'adresse2', 'adresse3', 'adresse4', 'ville',], 50);
    }

    public function getQueryFunctions(): array
    {
        return [
            new SimpleFunction('investisseur.query.type_investisseur', [$this, 'queryInvestisseur']),
            new SimpleFunction('investisseur.query.type_c_r_i', [$this, 'queryCRI']),
        ];
    }

    private function queryTypeInvest($typeInvestId): QueryBuilder
    {
        $om = $this->getObjectManager();
        $qb = $om->getRepository($this->getClass())->createQueryBuilder('a');

//        $qb->andWhere('a.' . self::DEDUPE_IS_DISABLE . ' = :dedupeIsDisable')
//            ->setParameter('dedupeIsDisable', false);

        $typeInvest = $om->getRepository('BoAdminBundle:TypeInvest')->find($typeInvestId);

        $qb->andWhere('a.typeInvest = :typeInvest')
            ->setParameter('typeInvest', $typeInvest);

        return $qb;
    }

    public function queryInvestisseur():QueryBuilder
    {
        return $this->queryTypeInvest(1);
    }

    public function queryCRI(): QueryBuilder
    {
        return $this->queryTypeInvest(2);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class'              => Investor::class,
            'translation_domain' => 'dedupe',
            'attribute_update'   => 'updated',
            'attribute_create'   => 'created',
            'attribute_basket'   => 'isCorbeille',
        ]);
    }
}
