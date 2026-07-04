<?php

namespace App\Command\Helper;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\Yaml\Yaml;

class ClientConfig
{
    const FILENAME = 'services.yaml';

    private bool $isValid = false;
    private array $params = [];
    private string $backupDir;
    private Finder $finderClient;

    public function __construct(private SplFileInfo $dirClient,
                                private string      $bddRootPassword,
                                private string      $bddBackupDir)
    {
        $filenameParam = $dirClient->getPathname() . '/packages/' . self::FILENAME;

        if (file_exists($filenameParam)) {
            $this->isValid = true;
            $this->params = Yaml::parseFile($filenameParam)['parameters'];
        }

        $this->backupDir = $bddBackupDir . '/' . $this->getDatabaseName();

        $fs = new Filesystem();
        $fs->mkdir($this->backupDir);
        $fs->mkdir($this->backupDir . '/weeks');

        $finderClient = new Finder();
        $finderClient->in($this->backupDir);
        $this->finderClient = $finderClient;
    }

    public function getDatabaseName(): string
    {
        return $this->params['database_name'];
    }

    public function isValid(): bool
    {
        return $this->isValid;
    }

    public function getName(): string
    {
        return $this->dirClient->getFilename();
    }

    public function getDefaultLocale(): string
    {
        return $this->params['default_locale'];
    }

    public function getDatabaseUser(): string
    {
        return $this->params['database_user'];
    }

    public function getDatabasePassword(): string
    {
        return $this->params['database_password'];
    }

    public function countSave(): int
    {
        return $this->finderClient->files()->count();
    }

    public function lastSave(): ?string
    {
        return $this->lastSaves(1)[0];
    }

    public function lastSaves(int $count = 5): array
    {
        $a = 0;

        $r = [];
        foreach ($this->finderClient->sortByName()->reverseSorting()->files() as $file) {
            $r[] = $file->getFilename();

            if (++$a >= $count) {
                break;
            }
        }

        return $r;
    }

    public function clean(int $countMax = 50, $formatOption = true): array
    {
        $this->saveWeek();

        $rapports = [];
        $fs = new Filesystem();

        /** @var SplFileInfo $file */
        foreach ($this->finderClient->sortByName()->reverseSorting()->name('*.gz')->files() as $file) {
            if ($countMax-- <= 0) {
                if ($formatOption) {
                    $rapports[] = "<error>REMOVE: {$file->getFilename()}</error>";
                } else {
                    $rapports[] = $file->getFilename();
                }

                $fs->remove($file);
            }
        }

        return $rapports;
    }

    public function saveWeek(): void
    {
        $d1 = '>= ' . date('Y') . '-' . date('m') . '-01';
        $d2 = '<= ' . date('Y') . '-' . date('m') . '-28';

        $files = $this->finderClient->in($this->backupDir . '/weeks')->files()->date($d1)->date($d2);

        if (0 === $files->count()) {
            foreach ($this->finderClient->in($this->backupDir)->files()->date($d1)->date($d2) as $file) {
                $fs = new Filesystem();
                $fs->copy($file->getRealPath(), $this->backupDir . '/weeks/' . $file->getFilename());

                break;
            }
        }
    }

}
