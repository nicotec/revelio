<?php

namespace Nicotec\ChatBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('nicotec_chat');

        $treeBuilder->getRootNode()
            ->children()
                ->enumNode('db_driver')
                    ->values(['orm', 'mongo_db'])
                    ->defaultValue('orm')
                ->end()
                ->scalarNode('manager')
                    ->defaultNull()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
