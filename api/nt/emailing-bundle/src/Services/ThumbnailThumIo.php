<?php

namespace Nicotec\EmailingBundle\Services;

use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\String\ByteString;

class ThumbnailThumIo
{
    const auth = '54169-dgdfgfdgdf';

    public function __construct(private Directory $directory)
    {
    }

    private function getUrlImg($url): string
    {
        return 'https://image.thum.io/get/auth/' . self::auth . '/' . $url;
    }

    private function getUrlPdf($url): string
    {
        return 'https://image.thum.io/get/pdfSource/auth/' . self::auth . '/' . $url;
    }

    public function saveImg(string $url, string $prefix = '')
    {
        $url = strtolower($url);

        if (str_ends_with($url, '.pdf')) {
            $urlConnect = $this->getUrlPdf($url);
            $extension = '.pdf';
        } else {
            $urlConnect = $this->getUrlImg($url);
            $extension = '.png';
        }

        $filename = $prefix . '___' . ByteString::fromRandom(10) . $extension;

//        (new Filesystem())->dumpFile($this->directory->getStorageCache() . '/' . $filename, file_get_contents($urlConnect));
        (new Filesystem())->dumpFile('/srv/api/' . $filename, file_get_contents($urlConnect));

//        echo $this->directory->getStorageCache() . '/' . $filename;
        echo $urlConnect;
    }

}
