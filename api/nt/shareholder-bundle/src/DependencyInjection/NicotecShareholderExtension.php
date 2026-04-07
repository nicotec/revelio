<?php

namespace Nicotec\ShareholderBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\Yaml\Yaml;

class NicotecShareholderExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('ntsh.dbDriver', $config['db_driver']);
        $container->setParameter('ntsh.manager', $config['manager']);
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
                    __DIR__ . '/../../templates' => 'NicotecShareholderBundle',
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
