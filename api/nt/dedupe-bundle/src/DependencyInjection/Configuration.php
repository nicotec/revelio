<?php

namespace Nicotec\DedupeBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('nicotec_dedupe');

        $treeBuilder->getRootNode()
            ->children()
                ->enumNode('db_driver')
                    ->values(['orm', 'mongo_db'])
                    ->defaultValue('orm')
                ->end()
                ->scalarNode('manager')
                    ->defaultNull()
                ->end()
                ->scalarNode('root_model')
                    ->defaultValue('Dedupe/Model')
                ->end()
                ->scalarNode('calculation')
                    ->cannotBeEmpty()
                    ->defaultValue('Nicotec\DedupeBundle\Calculation\Method\Indexed')
                ->end()
                ->arrayNode('mappings')
                    ->useAttributeAsKey('prefix')
                        ->prototype('variable')
                    ->end()
                ->end()
                ->scalarNode('twig_parent')
                    ->cannotBeEmpty()
                    ->defaultValue('@NicotecDedupe/twig_parent.html.twig')
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
