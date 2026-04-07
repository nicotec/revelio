<?php

namespace Nicotec\EventBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    const RELATIVE_URL = '/ntevent';

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('nicotec_event');

        $treeBuilder->getRootNode()
            ->children()
                ->enumNode('db_driver')
                    ->values(['orm', 'mongo_db'])
                    ->defaultValue('orm')
                ->end()
                ->scalarNode('manager')
                    ->defaultNull()
                ->end()
                ->scalarNode('storage')
                    ->cannotBeEmpty()
                    ->defaultValue('%kernel.project_dir%/public'. self::RELATIVE_URL)
                ->end()
                ->scalarNode('relative_url')
                    ->cannotBeEmpty()
                    ->defaultValue(self::RELATIVE_URL)
                ->end()
                ->scalarNode('domain_full')
                    ->defaultNull()
                ->end()
                ->scalarNode('email_dev_send')
                    ->defaultNull()
                ->end()
                ->scalarNode('listener_send')
                    ->defaultNull()
                ->end()
                ->scalarNode('listener_mailbox')
                    ->defaultNull()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
