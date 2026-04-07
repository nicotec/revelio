<?php

namespace Nicotec\MailboxBundle\Util;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class UploadedFileSecu
{
    /** @var UploadedFile */
    private $uploadedFile;
    private $generateName;
    private $allowedExtensions;
    private $statusCode = 0;
    private $statusInfo;
    private $fileSizeLimitMoBytes = 0;
    private $dirLimitMoBytes = 1000;
    private $dirLimit;
    private $dirSize = 0;
    private $mailer;
    private $emailSupport;
    private $isSend;

    public function __construct(\Swift_Mailer $mailer = null, $emailSupport = null)
    {
        $this->mailer = $mailer;
        $this->emailSupport = $emailSupport;
    }

    public function ini(UploadedFile $uploadedFile, $secu = true)
    {
        $this->uploadedFile = $uploadedFile;

        $this->generateName = $secu ? bin2hex(random_bytes(4)) . '_' . $this->getFilterName() : $this->getFilterName();
    }

    public function getUploadedFile()
    {
        return $this->uploadedFile;
    }

    public function getDirSize()
    {
        if ($this->dirSize) {
            return round(($this->dirSize / 1048576));
        }

        return 0;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }

    public function getStatusInfo()
    {
        return $this->statusInfo;
    }

    public function getGenerateName()
    {
        return $this->generateName;
    }

    public function getFilterName()
    {
        return preg_replace('/[^0-9a-z-_=.]/i', '', $this->uploadedFile->getClientOriginalName());
    }

    public function setLimitAllowedExtensions(array $allowedExtensions)
    {
        return $this->allowedExtensions = $allowedExtensions;
    }

    public function setFileSizeLimit($fileSizeLimitMoBytes)
    {
        $this->fileSizeLimitMoBytes = $fileSizeLimitMoBytes;
    }

    public function setDirSizeLimit($dirLimit, $dirLimitMoBytes)
    {
        $this->dirLimit = $dirLimit;
        $this->dirLimitMoBytes = $dirLimitMoBytes;

        $this->iniDirSize($dirLimit);
    }

    public function getDirLimitMoBytes()
    {
        return $this->dirLimitMoBytes;
    }

    public function isValid()
    {
        if (!$this->isExtensionValid($this->uploadedFile->getClientOriginalExtension())) {
            $this->statusInfo = 'ext - ' . $this->uploadedFile->getClientOriginalExtension();

            $this->statusCode = 301;

            return false;
        }

        if (1 === preg_match('/.php|.htaccess|..\/|\/../i', $this->uploadedFile->getClientOriginalName())) {
            $this->statusInfo = 'root - ' . $this->uploadedFile->getClientOriginalName();

            $this->statusCode = 302;

            return false;
        }

        if ($this->dirLimit && $this->dirLimitMoBytes > 0) {
            $this->iniDirSize($this->dirLimit);

            if ($this->getDirSize() > $this->dirLimitMoBytes) {
                $this->statusInfo = 'dirSize - ' . $this->dirLimit . ' - ' . $this->getDirSize() . ' > ' . $this->dirLimitMoBytes;

                $this->statusCode = 303;

                $this->sendDiskFull();

                return false;
            }
        }

        if ($this->fileSizeLimitMoBytes > 0
            && $this->fileSizeLimitMoBytes < $round = round(($this->uploadedFile->getSize() / 1048576), 2)) {
            $this->statusInfo = 'fileSize - ' . $this->fileSizeLimitMoBytes . ' < ' . $round;

            $this->statusCode = 304;

            return false;
        }

        $this->statusCode = 200;

        return true;
    }

    public function move($directory, $name = null)
    {
        if ($this->isValid()) {
            $name = $name ? $name : $this->getGenerateName();

            return $this->uploadedFile->move($directory, $name);
        }

        return false;
    }

    private function isExtensionValid($extension)
    {
        $allowedExtensions = ($this->allowedExtensions) ? $this->allowedExtensions : $this->exentions();

        if (false === array_search(strtolower($extension), $allowedExtensions, true)) {
            return false;
        }

        return true;
    }

    private function iniDirSize($directory)
    {
        if (is_dir($directory)) {
            if ($dh = opendir($directory)) {
                while (($file = readdir($dh)) !== false) {
                    if ($file != "." && $file != "..") {
                        if (is_file($directory . "/" . $file)) {
                            $this->dirSize += filesize($directory . "/" . $file);
                        }

                        if (is_dir($directory . "/" . $file)) {
                            $this->iniDirSize($directory . "/" . $file);
                        }
                    }
                }
            }

            closedir($dh);
        }
    }

    private function sendDiskFull()
    {
        if (!$this->isSend && $this->mailer && $this->emailSupport) {
            $message = new \Swift_Message();
            $message->setSubject('FDM: cloud full');
            $message->setFrom($this->emailSupport);
            $message->setTo($this->emailSupport);
            $message->setBody('Le client n a plus de place sur son dossier: ' . $this->statusInfo);

            $this->mailer->send($message);

            $this->isSend = true;
        }
    }

    private function exentions()
    {
        return [
            '3gp',
            'abw',
            'ai',
            'aiff',
            'anx',
            'axa',
            'axv',
            'avi',
            'bin',
            'torrent',
            'blend',
            'bmp',
            'bz2',
            'h',
            'c',
            'css',
            'csv',
            'deb',
            'djvu',
            'xls',
            'swf',
            'flv',
            'flac',
            'gif',
            'xcf',
            'kmz',
            'gz',
            'html',
            'jpg',
            'kml',
            'tex',
            'cls',
            'dvi',
            'sty',
            'mka',
            'mkv',
            'mid',
            'mng',
            'mp3',
            'mpg',
            'mp4',
            'oga',
            'ogx',
            'spx',
            'ogv',
            'ogg',
            'odc',
            'odb',
            'odf',
            'odg',
            'otg',
            'odi',
            'odp',
            'otp',
            'ods',
            'ots',
            'odt',
            'odm',
            'ott',
            'sxw',
            'sxc',
            'sxi',
            'pas',
            'pdf',
            'psd',
            'png',
            'pgn',
            'eps',
            'ps',
            'ppt',
            'mov',
            'qt',
            'ra',
            'ram',
            'rm',
            'rpm',
            'rtf',
            'svg',
            'sdd',
            'sdw',
            'sit',
            'txt',
            'tgz',
            'tif',
            'ttf',
            'wav',
            'asf',
            'wmv',
            'doc',
            'xml',
            'xspf',
            'zip',
        ];
    }
}
