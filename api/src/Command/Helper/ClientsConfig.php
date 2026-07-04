<?php

namespace App\Command\Helper;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Process\Process;

/**
 * @todo supprimer les accès client % dans mariadb mais par ip pour heidiSQL ???
 *
 * Class ClientsConfig
 * @package App\Command\Helper
 */
class ClientsConfig
{
    private Finder $finder;
    private array $clientsName = [];
    private string $mysqlUserIp = '172.%';
    private ?OutputInterface $output = null;

    public function __construct(KernelInterface $kernel,
                                private string $bddHost,
                                private string $bddRootPassword,
                                private string $bddBackupDir,
                                private string $bddBackupUser,
                                private string $bddBackupPassword)
    {
        $dir = $kernel->getProjectDir() . '/config/clients';

        $this->finder = new Finder();
        $this->finder->in($dir)->depth(0)->sortByName();
    }

    public function setOutput(OutputInterface $output): self
    {
        $this->output = $output;

        return $this;
    }

    public function bddConnection(): Connection
    {
        $connectionParams = [
            'url' => "mysql://{$this->getBddBackupUser()}:{$this->getBddRootPassword()}@{$this->getBddHost()}",
        ];

        $this->output?->writeln('<comment>url: ' . $connectionParams['url'] . '</comment>');
        $this->output?->writeln('<comment>ip: ' . $this->ip() . '</comment>');

        return DriverManager::getConnection($connectionParams);
    }

    /**
     * @return ClientConfig[]
     */
    public function clients(?string $name = null): array
    {
        $clients = [];

        if ($name) {
            if ($name !== 'all') {
                $this->finder->name($name);
            }

            /** @var SplFileInfo $client */
            foreach ($this->finder->directories() as $dirClient) {
                $this->clientsName[] = $dirClient->getFilename();

                $clients[] = new ClientConfig($dirClient, $this->bddRootPassword, $this->bddBackupDir);
            }
        }

        return $clients;
    }

    public function getClientsName(): array
    {
        $this->clients();
        array_unshift($this->clientsName, "");

        return $this->clientsName;
    }

    /**
     * @deprecated
     * @todo mettre dans une variable ou un truc automatique, genre un tableau avec les indications nom et ip de la machine
     */
    public function listEnvs()
    {
        return [
            'local',
            'prod',
            'preprod',
            'prod2',
            'valeo_prod',
            'valeo_preprod',
            'valeo_prod2',
        ];
    }

    public function localEnv()
    {
        return 'local';
    }

    public function prodEnv()
    {
        return 'prod';
    }

    public function getMysqlUserIp(): string
    {
        return $this->mysqlUserIp;
    }

    public function getBddHost(): string
    {
        return $this->bddHost;
    }

    public function getBddBackupDir(): string
    {
        return $this->bddBackupDir;
    }

    public function getBddRootPassword(): string
    {
        return $this->bddRootPassword ?? '';
    }

    public function getBddBackupUser(): string
    {
        return $this->bddBackupUser ?? 'root';
    }

    public function getBddBackupPassword(): string
    {
        return $this->bddBackupPassword;
    }

    public function generateFilenameSql(string $bddName): string
    {
        $fs = new Filesystem();
        $fs->mkdir($this->bddBackupDir . '/' . $bddName);

        return $bddName . '/' . $bddName . '_' . (new \DateTime())->format('YmdHi') . '.sql';
    }

    public function lastSave(string $bddName): ?string
    {
        $finderConfig = new Finder();
        $finderConfig->in($this->bddBackupDir . '/' . $bddName);

        foreach ($finderConfig->sortByChangedTime()->reverseSorting()->files() as $file) {
            return $bddName . '/' . $file->getFilename();
        }

        return null;
    }

    public function ip(): ?string
    {
        $process = new Process(['curl', 'ifconfig.me']);
        $process->run();

        return $process->getOutput();
    }
}
