<?php

namespace Nicotec\CrmBundle\DependencyInjection;

use Nicotec\CrmBundle\Services\Search\General\SearchGeneralInterface;
use Nicotec\CrmBundle\Services\Search\Emails\SearchEmailsInterface;
use Nicotec\CrmBundle\Services\Security\VoterCrmInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\Yaml\Yaml;

class NicotecCrmExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('ntcrm.storage', $config['storage']);
        $container->setParameter('ntcrm.relativeUrl', $config['relative_url']);
        $container->setParameter('ntcrm.emailAdmin', $config['email_admin']);

//        $container->registerForAutoconfiguration(SearchGeneralInterface::class)->addTag('app.search.bar');
        $container->registerForAutoconfiguration(SearchEmailsInterface::class)->addTag('app.search.emails');
//        $container->registerForAutoconfiguration(VoterCrmInterface::class)->addTag('crm.voter');
    }

    public function prepend(ContainerBuilder $container)
    {
        $path = __DIR__ . '/../../config/prepend/';
        $files = scandir($path);

        foreach ($files as $file) {
            if (preg_match('/\.yaml$/', $file)) {
                $settings = Yaml::parse(file_get_contents($path . $file));
                if (is_array($settings)) {
                    foreach ($settings as $name => $value) {
                        if (is_array($value)) {
                            $container->loadFromExtension($name, $value);
                        }
                    }
                }
            }
        }

        $container
            ->loadFromExtension('twig', [
                'paths' => [
                    __DIR__ . '/../../templates' => 'NicotecCrmBundle',
                ]
            ])
            ->loadFromExtension('api_platform', [
                'mapping' => [
                    'paths' => [
                        __DIR__ . '/../Entity',
                    ]
                ]
            ]);
    }
}
