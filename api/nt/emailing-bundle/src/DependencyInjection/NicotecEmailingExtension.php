<?php

namespace Nicotec\EmailingBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\Yaml\Yaml;

class NicotecEmailingExtension extends Extension implements PrependExtensionInterface
{
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../../config'));
        $loader->load('services.yaml');
        $loader->load('parameters.yaml');

//        $config['relative_url'] = preg_replace(['#^([[:alpha:]]{1})#', '{/$}', '#(/){2,}#'], ['/$1', '', '/'], $config['relative_url']);

        $container->setParameter('ntem.dbDriver', $config['db_driver']);
        $container->setParameter('ntem.manager', $config['manager']);
        $container->setParameter('ntem.storage', $config['storage']);
        $container->setParameter('ntem.relativeUrl', $config['relative_url']);
        $container->setParameter('ntem.domainFull', $config['domain_full']);
        $container->setParameter('ntem.dateFormatClassify', $config['date_format_classify']);
        $container->setParameter('ntem.lookupApikey', $config['lookup_apikey']);
        $container->setParameter('ntem.emailDevSend', $config['email_dev_send']);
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
                    __DIR__ . '/../../templates' => 'NicotecEmailingBundle',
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
