<?php

namespace Nicotec\GeoBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\Yaml\Yaml;

class NicotecGeoExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('nt.geo.db_driver', $config['db_driver']);
        $container->setParameter('nt.geo.manager', $config['manager']);
        $container->setParameter('nt.geo.model_locations', $config['model_locations']);
//        $container->setParameter('nt.geo.rapport', $config['rapport']);
        $container->setParameter('nt.geo.rapport', []);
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
                    __DIR__ . '/../../templates' => 'NicotecGeoBundle',
                ]
            ])
            ->loadFromExtension('api_platform', [
                'mapping' => [
                    'paths' => [
                        __DIR__ . '/../Entity',
                    ]
                ]
            ])
        ;
    }
}
