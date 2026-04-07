<?php

namespace Nicotec\EmailingBundle\Elastic;

use JoliCode\Elastically\Client as ClientElastically;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\Finder\Finder;

/**
 * @todo
 * https://github.com/jolicode/elastically
 */
class ManagerElastic
{
    private array $mappings = [];
    private ClientElastically $client;

    public function __construct(string $elasticsearchHost)
    {
        $finder = new Finder();
        $finder->in(__DIR__ . '/../Entity/Elastic');

        foreach ($finder->files() as $file) {
            $this->mappings[Container::underscore($file->getFilenameWithoutExtension())]
                = 'Nicotec\EmailingBundle\Entity\Elastic\\' . $file->getFilenameWithoutExtension();
        }

        $this->client = new ClientElastically([
            'host' => $elasticsearchHost,
            ClientElastically::CONFIG_MAPPINGS_DIRECTORY => __DIR__ . '/../Resources/config/mappings',
            ClientElastically::CONFIG_INDEX_CLASS_MAPPING => array_merge($this->mappings, [
//                'index' => 'classname'
            ]),]);
    }

    public function getClient(): ClientElastically
    {
        return $this->client;
    }

    public function getMappings(): array
    {
        return $this->mappings;
    }

    public function ini(string $indexName): void
    {
        $indexBuilder = $this->client->getIndexBuilder();
        $index = $indexBuilder->createIndex($indexName);
        $indexBuilder->markAsLive($index, $indexName);
    }

    public function deleteByIndex(string $indexName): void
    {
        $indexer = $this->client->getIndexer();

        $results = $this->client->getIndex($indexName)->search('newsletters');

//        var_dump($results->getDocuments());
//        die('---***********************<br>');

        foreach ($results->getDocuments() as $document) {
//            echo '<br>--' . $document->getId();
            $indexer->scheduleDelete($indexName, $document->getId());
        }

        $indexer->flush();
        $indexer->refresh($indexName);
    }
}
