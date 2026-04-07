<?php

namespace Nicotec\DedupeBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\Yaml\Yaml;

class NicotecDedupeExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('nt.dedupe.dbDriver', $config['db_driver']);
        $container->setParameter('nt.dedupe.manager', $config['manager']);
        $container->setParameter('nt.dedupe.rootModel', $config['root_model']);
        $container->setParameter('nt.dedupe.calculation', $config['calculation']);
        $container->setParameter('nt.dedupe.mappings', $config['mappings']);
        $container->setParameter('nt.dedupe.twig.twigParent', $config['twig_parent']);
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
                    __DIR__ . '/../../templates' => 'NicotecDedupeBundle',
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
