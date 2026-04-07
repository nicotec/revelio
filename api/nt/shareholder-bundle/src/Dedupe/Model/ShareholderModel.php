<?php

namespace Nicotec\ShareholderBundle\Dedupe\Model;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\QueryBuilder;
use Nicotec\DedupeBundle\Component\OptionsResolver;
use Nicotec\DedupeBundle\Entity\Fusion;
use Nicotec\DedupeBundle\Entity\Profile;
use Nicotec\DedupeBundle\Mapper\AbstractDedupeType;
use Nicotec\DedupeBundle\Mapper\AttributeMapper;
use Nicotec\DedupeBundle\Mapper\FusionMapper;
use Nicotec\DedupeBundle\Mapper\ProfileMapper;
use Nicotec\DedupeBundle\Util\SimpleFunction;
use Nicotec\ShareholderBundle\Entity\Shareholder;

class ShareholderModel extends AbstractDedupeType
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
            ])
            ->add('ccn', null, [
                'coefficient' => 4,
            ]);
    }

    public function buildFusion(FusionMapper $fm): void
    {
//        $fm
//            ->add('nbVote', $fm::typeAdd)
//            ->add('nbVoteSimple', $fm::typeAdd)
//            ->add('nbVoteDouble', $fm::typeAdd)
//            ->add('nbActionAdm', $fm::typeAdd)
//            ->add('nbActionPorteur', $fm::typeAdd)
//            ->add('nbActionPur', $fm::typeAdd)
//            ->add('nbActionFoyer', $fm::typeAdd)
//            ->add('nbactionAutre', $fm::typeAdd)
//            ->add('nbaction21', $fm::typeAdd)
//            ->add('nbaction22', $fm::typeAdd)
//            ->add('nbaction23', $fm::typeAdd)
//            ->add('nbaction24', $fm::typeAdd)
//            ->add('nbaction25', $fm::typeAdd)
//            ->add('nbaction26', $fm::typeAdd)
//            ->add('nbaction27', $fm::typeAdd)
//            ->add('nbaction28', $fm::typeAdd)
//            ->add('nbaction29', $fm::typeAdd)
//            ->add('nbaction210', $fm::typeAdd)
//            ->add('nbaction211', $fm::typeAdd)
//            ->add('nbaction212', $fm::typeAdd)
//            ->add('nbaction2A', $fm::typeAdd)
//            ->add('nbaction2B', $fm::typeAdd)
//            ->add('nbaction2C', $fm::typeAdd)
//            ->add('nbaction2D', $fm::typeAdd)
//            ->add('nbaction2E', $fm::typeAdd)
//            ->add('nbaction2F', $fm::typeAdd)
//            ->add('relEventDateInstis', $fm::typeCollection, [
//                'dedupe_model' => 'eventDate',
//            ])
//            ->add('relInstiTypedocs', $fm::typeCollection, [
//                'dedupe_model' => 'typeDocInsti',
//            ]);
    }

    public function buildProfile(ProfileMapper $pm): void
    {
        $pm
            ->add('actionnaire.profile.personne', ['firstname', 'lastname', 'codePostal',], 100, ['adresse', 'adresse2', 'adresse3', 'adresse4', 'ville',], 30)
            ->add('actionnaire.profile.pays1', ['firstname', 'lastname', 'country',], 100, ['firstname', 'lastname', 'country',], 30)
            ->add('actionnaire.profile.pays2', ['firstname', 'country',], 100, ['firstname', 'country',], 30)
            ->add('actionnaire.profile.foyer', ['firstname', 'codePostal', 'adresse3',], 100, ['firstname', 'codePostal', 'adresse3',], 100)
            ->add('actionnaire.profile.email', ['email'], 100, ['email'], 100)
            ->add('test-email', ['firstname', 'lastname', 'email'], 100, ['email'], 30);
    }

    public function getQueryFunctions(): array
    {
        return [
            new SimpleFunction('actionnaire.query.all', [$this, 'queryActionnaire']),
            new SimpleFunction('actionnaire.query.nofoyer', [$this, 'queryNofoyer']),
            new SimpleFunction('actionnaire.query.nominatif', [$this, 'queryNominatif']),
            new SimpleFunction('actionnaire.query.club', [$this, 'queryClub']),
//            new SimpleFunction('actionnaire.query.test', [$this, 'queryTest']),
//            new LockFunction('actionnaire.lock.club', [$this, 'lockClub']),
        ];
    }

    public function queryActionnaire(): QueryBuilder
    {
        /** @var EntityManager $om */
        $om = $this->getObjectManager();

        $qb = $om->getRepository($this->getClass())->createQueryBuilder('a');
//        $qb->andWhere('a.isCorbeille = 0');
        $qb->andWhere('a.firstname != \'\' AND a.firstname IS NOT NULL');
        $qb->andWhere('a.lastname != \'\' AND a.lastname IS NOT NULL');

        return $qb;
    }

    public function queryNofoyer(): QueryBuilder
    {
        $qb = $this->queryActionnaire();
//        $qb->andWhere('a.firstname = \'MEURILLON\'');
//        $qb->andWhere('a.id = 236122 OR a.id = 236121');
//        $qb->setMaxResults('20000')
//        $qb->andWhere('a.foyer IS NULL');
        $qb->andWhere('a.codePostal != \'\' AND a.codePostal IS NOT NULL');
        $qb->andWhere('a.adresse3 != \'\' AND a.adresse3 IS NOT NULL');

        return $qb;
    }

    public function queryNominatif(): QueryBuilder
    {
        $qb = $this->queryActionnaire();
        $qb->andWhere('a.isNominatif = 1');

        return $qb;
    }

    public function queryClub(): QueryBuilder
    {
        $qb = $this->queryActionnaire();
        $qb->andWhere('a.isClub = 1');

        return $qb;
    }

    /**
     * @deprecated
     * @todo pas utile ?? $model->getNtEventUserClub() ??
     * Pas de déboublonnage sur les comptes club en double, vérifier à la main
     */
    public function postDetectEvent(Profile $profile): void
    {
        $om = $this->getObjectManager();
        $fusions = $om->getRepository(Fusion::class)->byIsNoValid($profile, 0);

        foreach ($fusions as $key => $fusion) {
            /** @var Shareholder $model */
            $model = $om->find($this->getClass(), $fusion['idModelDelete']);

            /** @var Fusion $fusion */
            $fusionModel = $om->getRepository(Fusion::class)->find($fusion['id']);

            if ($model instanceof Shareholder) {
                if ($model->getIsClub()) {
                    $fusionModel->setIsLock(true);
                    $fusionModel->setLockCode('lock_isclub');
                }
            }

            if ($key % 100) {
                $om->flush();
                $om->clear();
            }
        }

        $om->flush();
        $om->clear();
    }

    /*
     * @todo or @deprecated
     * Désactive l'event doctrine (orm) du calcul des stats pour les eventDate
     */
    public function preFusionEvent(Profile $profile): void
    {
        /** @var EntityManager $em */
        $em = $this->getObjectManager();

        //@todo erreur car $this->getObjectManager() ci-dessus ne fonctionne pas !!!
        $em = $container->get('doctrine')->getManager();

        $em->getEventManager()->removeEventListener(
            ['postPersist', 'postUpdate', 'postRemove'],
            $container->get('doctrine.event.event_date')
        );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class'              => Shareholder::class,
            'translation_domain' => 'dedupe',
            'attribute_update'   => 'updated',
            'attribute_create'   => 'created',
            'attribute_basket'   => 'isCorbeille',
        ]);
    }
}
