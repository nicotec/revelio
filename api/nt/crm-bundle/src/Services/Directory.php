<?php

namespace Nicotec\CrmBundle\Services;

use Nicotec\CrmBundle\Entity\Config;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\RequestStack;

class Directory
{
    const DIR_ROOT = '/_crm';
    const DIR_LOGO = '/_logo';

    public function __construct(RequestStack   $requestStack,
                                private string $ntCrmStorage,
                                private string $ntCrmRelativeUrl,
    )
    {
    }

    public function getStorage(): string
    {
        return $this->ntCrmStorage;
    }

    public function getStorageIntern(): string
    {
        return $this->ntCrmStorage . self::DIR_ROOT;
    }

    public function getDirLogo($mkdir = false): string
    {
        $dir = $this->getStorageIntern() . self::DIR_LOGO;

        if ($mkdir) {
            $fs = new Filesystem();
            $fs->mkdir($dir);
        }

        return $dir;
    }

    public function getUrlDirLogo(Config $config): string
    {
        return $this->ntCrmRelativeUrl . '/' . $config->getLogo();
    }
}
