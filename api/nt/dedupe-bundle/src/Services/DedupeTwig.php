<?php

namespace Nicotec\DedupeBundle\Services;

use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;

/**
 * @deprecated
 */
class DedupeTwig
{
    public function __construct(private Environment $twig, private string $ntDedupeTwigParent)
    {
    }

    private function getRootDir(): string
    {
//        return str_replace(['\Services', '\\'], '', __NAMESPACE__) . '::';
        return '@NicotecDedupe/';
    }

    private function exists($t): string
    {
//        $twigBase = 'Dedupe/' . $t;
        $twigBundle = $this->getRootDir() . $t;
//        $twigBundle ='NicotecDedupeBundle::'. $t;
//        $twigBundle ='@NicotecDedupe/Dedupe/index.html.twig';

//        die($twigBundle);

        if ($this->twig->getLoader()->exists($twigBundle)) {
            return $twigBundle;
        } else {
            throw new \Exception('Template no exist : ' . $twigBundle);
        }
    }

    private function addDefaultParameters($parameters): array
    {
        $parameters['dirDedupe'] = $this->getRootDir();
        $parameters['twig_parent'] = $this->ntDedupeTwigParent;

        return $parameters;
    }

    public function render($view, $parameters = []): Response
    {
        $parameters = $this->addDefaultParameters($parameters);

        return new Response($this->twig->render($this->exists($view), $parameters));
    }

    /**
     * Rendu externe (pour les foyers par exemple)
     */
    public function renderCustom($view, $parameters = []): Response
    {
        $parameters = $this->addDefaultParameters($parameters);

        return new Response($this->twig->render($view, $parameters));
    }

    /**
     * Ajoute des templates des tables (model) pour le rendu html des résultats.
     */
    public function getTwigDir($modelName): string
    {
        $t = 'Model/' . Container::underscore($modelName) . '.html.twig';

        return $this->exists($t);
    }
}
