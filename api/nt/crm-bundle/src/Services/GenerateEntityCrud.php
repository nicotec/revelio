<?php

namespace Nicotec\CrmBundle\Services;

use Doctrine\Inflector\Inflector;
use Doctrine\Inflector\InflectorFactory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Container;

class GenerateEntityCrud
{
    const API = 'api/';
    const ENTITY_DIR = '\Entity\\';

    private Inflector $inflectorFactory;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->inflectorFactory = InflectorFactory::create()->build();
    }

    public function getListMenu(string $slug, string $namespacePrefix, string $routePrefix = '', array $exception = []): array
    {
        $classNames = ($this->em->getConfiguration()->getMetadataDriverImpl()->getAllClassNames());

        $data = [];
        $data[$slug] = [];
        foreach ($classNames as $className) {
            if (str_starts_with($className, $namespacePrefix)) {
                $name = lcfirst($this->getEntityNameSimple($className));

                $data[$slug][] = [
                    'name' => $name,
                    'rn' => base64_encode($this->route($routePrefix, $className)),
                    'cn' => base64_encode($className),
//                    'url'=> $this->route($routePrefix, $className),
//                    'namespace' => $this->route($routePrefix, $className),
                ];
            }
        }

        return $data;
    }

    private function getEntityNameSimple(string $className): string
    {
        return str_replace(self::ENTITY_DIR, '', strstr($className, self::ENTITY_DIR));
    }

    public function routeApi($className): string
    {
        $simpleName = str_replace([
            'Nicotec\ShareholderBundle',
            'Nicotec\EmailingBundle',
            'Nicotec\EventBundle',
            self::ENTITY_DIR
        ], [
            'ntsh',
            'ntem',
            'ntevent',
            ''], $className);

        return '/' . self::API . str_replace('_', '-',
                Container::underscore($this->inflectorFactory->pluralize($simpleName)));
    }

    private function route($routePrefix, $className): string
    {
        return '/' . $routePrefix
            . str_replace('_', '-', Container::underscore($this->inflectorFactory->pluralize($this->getEntityNameSimple($className))));
    }
}
