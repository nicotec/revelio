<?php

namespace Nicotec\DriveBundle\Finder;

use Imagick;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

class FinderDrive
{
    const THUMBS = '__thumbs';
    const MAX_STORAGE = 21474836480; #20Go

    public function __construct(private string $ntDrStorage, private bool $isResult = false)
    {
        set_time_limit(5);

        $fs = new Filesystem();

        if (!$fs->exists($ntDrStorage)) {
            $fs->mkdir($ntDrStorage);
        }
    }

    private function getRelativePath($path): string
    {
        return str_replace($this->ntDrStorage, '', $path);
    }

    public function isResult(): bool
    {
        return $this->isResult;
    }

    public function breadcrumbs($path): array
    {
        $rps = explode('/', $this->getRelativePath($path));

        $root = '';
        $elements = [];
        foreach ($rps as $rp) {
            $root .= $rp ? '/' . $rp : $rp;
            $elements[] = [
                'name' => $rp,
                'root' => $root,
            ];
        }

        return $elements;
    }

    /**
     * @param int $level 0 = no limit
     */
    public function directories(string $path = '', int $level = 1, string $search = ''): array
    {
        $finder = (new Finder())->in($this->ntDrStorage . $path);
        $finder->exclude($this->excludeDirsRoot());

        if ($level > 0) {
            $finder->depth('< ' . $level);
        }

        if (strlen($search) >= 3) {
            $ss = explode('|', $search);
            foreach ($ss as $index => $s) {
                $finder->name('*' . $s . '*');
            }

            $finder->sortByModifiedTime()->reverseSorting();
        }

        $directories = [];
        $a = 1;
        foreach ($finder->directories() as $index => $directory) {
            $ff = (new Finder())->in($directory->getPathname())->depth('< 1');

            $directories[] = [
                'name'   => $directory->getFilename(),
                'path'   => $this->getRelativePath($directory->getPathname()),
                'size'   => $directory->getSize(),
                'nbDir'  => count($ff->directories()),
                'nbFile' => count($ff->files()),
            ];

            if ($a++ > 1000) {
                break;
            }
        }

        !$directories ?: $this->isResult = true;

        return $directories;
    }

    /**
     * @param int $level 0 = no limit
     */
    public function files(string $path = '', int $level = 1, string $search = ''): array
    {
        $finder = (new Finder())->in($this->ntDrStorage . $path);

        if ($level > 0) {
            $finder->depth('< ' . $level);
        }

        if (strlen($search) >= 3) {
            $prefix = substr($search, 0, 4);
            if ('ext:' === $prefix) {
                $ss = self::findTypeFilesByTitle(str_replace($prefix, '', $search));

                if (count($ss) === 0) {
                    return [];
                }

                foreach ($ss as $index => $extension) {
                    $finder->name('*' . $extension);
                }
            } elseif ('exc:' === $prefix) {
                foreach (array_keys(self::getTypeFiles()) as $index => $extension) {
                    $finder->notName('*' . $extension);
                }
            } else {
                foreach (explode('|', $search) as $index => $s) {
                    $finder->name('*' . $s . '*');
                }
            }


            $finder->sortByModifiedTime()->reverseSorting();
        }

        $files = [];
        $a = 1;
        foreach ($finder->files() as $index => $file) {
            $t = $file->getMTime();
            $files[] = [
                'name'      => $file->getFilename(),
                'path'      => $this->getRelativePath($file->getPath()),
                'size'      => $file->getSize(),
                'extension' => $file->getExtension(),
                'date'      => (new \DateTime("@$t"))->format('Y-m-d H:i:s'),
            ];

            if ($a++ > 1000) {
                break;
            }
        }

        !$files ?: $this->isResult = true;

        return $files;
    }

    public function recentFiles(): array
    {
        $finder = (new Finder())->in($this->ntDrStorage)
            ->exclude($this->excludeDirsRoot())
            ->sortByModifiedTime()
            ->reverseSorting()
            ->files();

        $a = 1;
        $files = [];
        foreach ($finder->files() as $file) {
            $t = $file->getMTime();
            $files[] = [
                'name'      => $file->getFilename(),
                'path'      => $this->getRelativePath($file->getPath()),
                'size'      => $file->getSize(),
                'extension' => $file->getExtension(),
                'date'      => (new \DateTime("@$t"))->format('Y-m-d H:i:s'),
            ];

            if ($a++ > 25) {
                break;
            }
        }

        !$files ?: $this->isResult = true;

        return $files;
    }

    public function storage(): array
    {
        $finder = (new Finder())->in($this->ntDrStorage)
            ->exclude($this->excludeDirsRoot());

        $size = 0;
        $sizeTypes = [];
        $nbTypes = [];
        foreach ($finder->files() as $index => $file) {
            $size += $file->getSize();

            if (isset(self::getTypeFiles()[$file->getExtension()])) {
                $t = self::getTypeFiles()[$file->getExtension()];
                isset($sizeTypes[$t]) ?
                    $sizeTypes[$t] += $file->getSize() : $sizeTypes[$t] = $file->getSize();

                isset($nbTypes[$t]) ?
                    $nbTypes[$t] += 1 : $nbTypes[$t] = 1;
            } else {
                isset($sizeTypes['other']) ?
                    $sizeTypes['other'] += 1 : $sizeTypes['other'] = 1;

                isset($nbTypes['other']) ?
                    $nbTypes['other'] += 1 : $nbTypes['other'] = 1;
            }
        }

        return [
            'total'      => $size,
            'max'        => self::MAX_STORAGE,
            'percentUse' => round($size * 100 / self::MAX_STORAGE, 2),
            'sizeTypes'  => $sizeTypes,
            'nbTypes'    => $nbTypes,
        ];
    }

    /**
     * @todo le faire auto
     */
    private function excludeDirsRoot(): array
    {
//        return [self::THUMBS, '___emailing___', '___mailbox___'];
        return [];
    }

    public function imagick()
    {
        // Create a new imagick object
        $imagick = new Imagick();

        // Get all the formats
        $formats = $imagick->queryFormats('*');
        print("<pre>" . print_r($formats, true) . "</pre>");
        die;

//            $thumbs[] =

//            $im = new Imagick($file->getPathname());
//            $im->writeImage($file->getFilenameWithoutExtension() . '.png');
//            $thumbs[] = $file->getFilenameWithoutExtension() . '.png';
    }

    public static function findTypeFilesByTitle($title)
    {
        return array_keys(self::getTypeFiles(), $title);
    }

    public static function getTypeFiles(): array
    {
        return [
            'aac'    => 'audio',
            'mp3'    => 'audio',
            'wav'    => 'audio',
            'avi'    => 'video',
            'mkv'    => 'video',
            'mp4'    => 'video',
            'mpg'    => 'video',
            'mpe'    => 'video',
            'mpeg'   => 'video',
            'txt'    => 'text',
            'htm'    => 'text',
            'html'   => 'text',
            'gif'    => 'image',
            'ico'    => 'image',
            'bmp'    => 'image',
            'jpeg'   => 'image',
            'jpg'    => 'image',
            'jpe'    => 'image',
            'png'    => 'image',
            'odg'    => 'image',
            'psd'    => 'image',
            'ai'     => 'image',
            'pdf'    => 'pdf',
            'odt'    => 'word',
            'doc'    => 'word',
            'docx'   => 'word',
            'csv'    => 'excel',
            'ods'    => 'excel',
            'xls'    => 'excel',
            'xlsx'   => 'excel',
            'odp'    => 'powerpoint',
            'pps'    => 'powerpoint',
            'ppt'    => 'powerpoint',
            'pptx'   => 'powerpoint',
            'zip'    => 'archive',
            'rar'    => 'archive',
            '7z'     => 'archive',
            'tgz'    => 'archive',
            'gz'     => 'archive',
            'tar.gz' => 'archive',
            'tar'    => 'archive',
            'bat'    => 'exe',
            'exe'    => 'exe',
            'sh'     => 'exe',
            'py'     => 'exe',
        ];
    }
}
