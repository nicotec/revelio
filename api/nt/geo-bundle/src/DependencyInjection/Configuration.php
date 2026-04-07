<?php

namespace Nicotec\GeoBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('nicotec_geo');

        $treeBuilder->getRootNode()
            ->children()
                ->enumNode('db_driver')
                    ->values(['orm', 'mongo_db'])
                    ->defaultValue('orm')
                ->end()
                ->scalarNode('manager')
                    ->defaultNull()
                ->end()
                ->arrayNode('rapport')
                    ->children()
                        ->booleanNode('is_send')
                            ->defaultFalse()
                        ->end()
                        ->scalarNode('subject')
                            ->defaultValue('Rapport')
                        ->end()
                        ->scalarNode('from')
                            ->defaultFalse()
                        ->end()
                        ->scalarNode('to')
                            ->defaultFalse()
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('model_locations')
                    ->useAttributeAsKey('name')
                    ->prototype('array')
                        ->children()
                            ->scalarNode('class')->end()
                            ->arrayNode('attributes')
                                ->children()
                                    ->arrayNode('address')
                                        ->children()
                                            ->scalarNode('name')->end()
                                        ->end()
                                    ->end()
                                    ->arrayNode('zipCode')
                                        ->children()
                                            ->scalarNode('name')->end()
                                        ->end()
                                    ->end()
                                    ->arrayNode('locality')
                                        ->children()
                                            ->scalarNode('name')->end()
                                        ->end()
                                    ->end()
                                    ->arrayNode('countryCode')
                                        ->children()
                                            ->scalarNode('name')->end()
                                            ->scalarNode('type')->end()
                                            ->arrayNode('options')
                                                ->children()
                                                    ->scalarNode('class')->end()
                                                    ->scalarNode('name')->end()
                                                ->end()
                                            ->end()
                                        ->end()
                                    ->end()
                                    ->arrayNode('updated')
                                        ->children()
                                            ->scalarNode('name')->end()
                                        ->end()
                                    ->end()
                                ->end()
                            ->end()
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
