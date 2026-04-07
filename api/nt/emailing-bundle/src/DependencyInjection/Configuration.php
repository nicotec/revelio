<?php

namespace Nicotec\EmailingBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    const RELATIVE_URL = '/ntemailing';

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('nicotec_emailing');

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
            ->defaultValue('%kernel.project_dir%/public' . self::RELATIVE_URL)
            ->end()
            ->scalarNode('relative_url')
            ->cannotBeEmpty()
            ->defaultValue(self::RELATIVE_URL)
            ->end()
            ->scalarNode('domain_full')
            ->defaultNull()
            ->end()
            ->scalarNode('date_format_classify')
            ->defaultValue('Ym')
            ->end()
            ->scalarNode('lookup_apikey')
            ->defaultNull()
            ->end()
            ->scalarNode('email_dev_send')
            ->defaultNull()
            ->end()
            ->end();

        return $treeBuilder;
    }
}
