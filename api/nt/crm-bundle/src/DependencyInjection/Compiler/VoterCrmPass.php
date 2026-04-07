<?php

namespace Nicotec\CrmBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

/** @deprecated ??? */
class VoterCrmPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $containerBuilder): void
    {
        // always first check if the primary service is defined
//        if (!$containerBuilder->has(TransportChain::class)) {
//            return;
//        }

//        $definition = $containerBuilder->findDefinition(TransportChain::class);

        // find all service IDs with the app.mail_transport tag
//        $taggedServices = $containerBuilder->findTaggedServiceIds('crm.voter');
//die;
//        foreach ($taggedServices as $id => $tags) {
//            echo '---' . $id;
//            die('---');
        // add the transport service to the TransportChain service
//            $definition->addMethodCall('addTransport', [new Reference($id)]);
//        }
    }
}
