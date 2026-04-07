<?php

namespace Nicotec\EmailingBundle\Services;

use Nicotec\EmailingBundle\Controller\PublicController;
use Nicotec\EmailingBundle\Entity\Attachment;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\Image;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\ModelNewsletterLang;
use Nicotec\EmailingBundle\Entity\Recipient;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\RouterInterface;

class Directory
{
    const DIR_ROOT = '/_emailing';
    const DIR_MODEL = '/models';
    const DIR_CL = '/campaigns';
    const NAME_OPEN_GIF = 'open.gif';
    const NAME_OPEN_TWIG = 'open_gif';

    private ?Request $request;

    public function __construct(private RouterInterface $router,
                                private RequestStack    $requestStack,
                                private ?string         $ntEmStorage,
                                private ?string         $ntEmRelativeUrl,
                                private ?string         $ntEmDateFormatClassify,
                                private ?string         $ntEmDomainFull,
    )
    {
    }

    public function getStorage(): string
    {
        return $this->ntEmStorage;
    }

    public function getStorageIntern(): string
    {
        return $this->ntEmStorage . self::DIR_ROOT;
    }

    public function getStorageCache(): string
    {
        return $this->ntEmStorage . self::DIR_ROOT . '/_cache';
    }

    public function getUrl(): string
    {
        if ($this->ntEmDomainFull) {
            return 'https://' . $this->ntEmDomainFull;
        }

        return $this->requestStack->getCurrentRequest()->getSchemeAndHttpHost();
    }

    public function getUrlRelative(): string
    {
        return $this->ntEmRelativeUrl . self::DIR_ROOT;
    }

    //ModelNewsletter
    public function dirRelativeModelNewsletterLang(ModelNewsletterLang $modelNewsletterLang): string
    {
        $prefixDate = self::DIR_MODEL;
        if ($this->ntEmDateFormatClassify) {
            $prefixDate .= '/' . $modelNewsletterLang->getCreated()->format($this->ntEmDateFormatClassify);
        }

        return $prefixDate . '/' . $modelNewsletterLang->getModelNewsletter()->getId()
            . '/' . $modelNewsletterLang->getId();
    }

    public function dirModelNewsletterLang(ModelNewsletterLang $modelNewsletterLang, string $path = ''): string
    {
        return $this->getStorageIntern() . $this->dirRelativeModelNewsletterLang($modelNewsletterLang) . $path;
    }

    //Campaign
    public function dirDirCampaign(Campaign $campaign): string
    {
        $prefixDate = self::DIR_CL;
        if ($this->ntEmDateFormatClassify) {
            $prefixDate .= '/' . $campaign->getCreated()->format($this->ntEmDateFormatClassify);
        }

        return $prefixDate . '/' . $campaign->getId();
    }

    public function delDirCampaign(Campaign $campaign): void
    {
        (new Filesystem())->remove($this->dirDirCampaign($campaign));
    }

    //CampaignLang
    public function dirRelativeCampaignLang(CampaignLang $campaignLang): string
    {
        return $this->dirDirCampaign($campaignLang->getCampaign()) . '/' . $campaignLang->getId();
    }

    public function dirCampaignLang(CampaignLang $campaignLang, ?string $path = null): string
    {
        return $this->getStorageIntern() . $this->dirRelativeCampaignLang($campaignLang) . $path;
    }

    public function urlCampaignLang(CampaignLang $campaignLang, ?string $path = null): string
    {
        return $this->getUrl() . $this->getUrlRelative() . $this->dirRelativeCampaignLang($campaignLang) . $path;
    }

    public function urlOpenCampaignLang(Recipient $recipient): string
    {
        $r = $this->router->generate(PublicController::RouteOpen, [
            'recipient' => $recipient->getId()
        ]);

        return $this->getUrl() . $r;
    }

    public function urlLinkCampaignLangByReplace(LinkCampaignLang $linkCampaignLang): string
    {
        $r = $this->router->generate(PublicController::RouteLink, [
            'linkCampaignLang' => $linkCampaignLang->getId(),
            'recipient' => '{{ recipient.id }}',
        ]);

        return $this->getUrl() . $r;
    }

    public function urlPreviewCampaignLangByReplace(CampaignLang $campaignLang, Recipient $recipient): string
    {
        $r = $this->router->generate(PublicController::RoutePreview, [
            'campaignLang' => $campaignLang->getId(),
            'recipient' => $recipient->getId(),
        ]);

        return $this->getUrl() . $r;
    }

    public function urlUnsubscribeCampaignLangByReplace(CampaignLang $campaignLang, Recipient $recipient): string
    {
        $r = $this->router->generate(PublicController::RouteUnsubscribe, [
            'campaignLang' => $campaignLang->getId(),
            'recipient' => $recipient->getId(),
        ]);

        return $this->getUrl() . $r;
    }

    public function dirOpenGif(): string
    {
        return __DIR__ . '/../../public/images/' . self::NAME_OPEN_GIF;
    }

    public function delDirCampaignLang(CampaignLang $campaignLang): void
    {
        (new Filesystem())->remove($this->dirCampaignLang($campaignLang));
    }

    //Attachment
    public function dirFileAttachment(Attachment $attachment): string
    {
        return $this->dirCampaignLang($attachment->getCampaignLang()) . '/' . Attachment::DIR . '/' . $attachment->getFilenameCustom();
    }

    public function urlFileAttachment(Attachment $attachment): string
    {
        return $this->urlCampaignLang($attachment->getCampaignLang()) . '/' . Attachment::DIR . '/' . $attachment->getFilenameCustom();
    }

    public function delFileAttachment(Attachment $attachment): void
    {
        $af = $this->dirFileAttachment($attachment);

        $fs = new Filesystem();
        if ($fs->exists($af)) {
            $fs->remove($af);
        }

        $finder = new Finder();
        if ($finder->in($af)->files()->count() === 0) {
            $this->delDirCampaignLang($attachment->getCampaignLang());
        }
    }

    //Image
    public function dirFileImage(Image $image): string
    {
        return $this->dirCampaignLang($image->getCampaignLang()) . '/' . Image::DIR;
    }

    public function delFileImage(Image $image): void
    {
        $af = $this->dirFileImage($image) . '/' . $image->getUrl();

        $fs = new Filesystem();
        if ($fs->exists($af)) {
            $fs->remove($af);
        }

        $finder = new Finder();
        if ($finder->in($af)->files()->count() === 0) {
            $this->delDirCampaignLang($image->getCampaignLang());
        }
    }

    public function getStorageExport(): string
    {
        return $this->getStorage() . '/export/emailing/';
    }



//    public function delFileImage(Image $image): void
//    {
//        $af = '';
//
//        $fs = new Filesystem();
//        if ($fs->exists($af)) {
//            $fs->remove($af);
//        }
//
//        $finder = new Finder();
//        if ($finder->in($af)->files()->count() === 0) {
//            $this->delDirCampaignLang($attachment->getCampaignLang());
//        }
//    }
//
//    public function delDirImage(CampaignLang $campaignLang): void
//    {
//        $fs = new Filesystem();
//        $fs->remove($this->dirCampaignLang($campaignLang));
//    }
}
