<?php

namespace Nicotec\MailboxBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    const RELATIVE_URL = '/ntmailbox';

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('nicotec_mailbox');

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
            ->end()
        ;

        return $treeBuilder;
    }
}
