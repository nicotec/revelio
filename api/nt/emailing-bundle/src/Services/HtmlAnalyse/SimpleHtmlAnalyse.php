<?php

namespace Nicotec\EmailingBundle\Services\HtmlAnalyse;

use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\Image;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\LinkType;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Html2Text\Html2Text;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\EventListener\ContextTemplateEvent;
use Nicotec\EmailingBundle\Services\Directory;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\ParameterBag;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Twig\Environment;

/**
 * @todo à implémenter ou savoir si c'est utile (ou juste DomHtmlAnalyse)
 */
class SimpleHtmlAnalyse
{
    private HttpClientInterface $client;
    private Filesystem $fs;
    private array $errors = [];
    private bool $isValid = true;
    private string $htmlOrigin;
    private CampaignLang $campaignLang;
    private bool $twigLoad = false;

    public function __construct(private EntityManagerInterface   $em,
                                private Directory                $directory,
                                private Environment              $twig,
                                private EventDispatcherInterface $eventDispatcher,
                                KernelInterface                  $kernel,
    )
    {
        $this->client = HttpClient::create();
        $this->fs = new Filesystem();

        if (!$kernel->isDebug()) {
            $twig->disableStrictVariables();
            $twig->disableDebug();
        }
    }

    private function addError($type, array $infos = []): void
    {
        $this->errors[][$type] = $infos;
        $this->isValid = false;
    }

    public function ini(CampaignLang $campaignLang): void
    {
        $this->errors = [];
        $this->isValid = true;

        $this->campaignLang = $campaignLang;
        $dir = $this->directory->dirCampaignLang($campaignLang);

        try {
            if ($this->fs->exists($dir)) {
                $this->fs->remove($dir);
            }

            $this->fs->mkdir($dir);
        } catch (Exception $e) {
            $this->addError('lt.errors.link.html', [
                'message' => "An error occurred while creating your directory at " . $e->getPath() . ' / ' . $e->getMessage()
            ]);
        }

        $this->htmlOrigin = $this->campaignLang->getTextHtmlOrigin();

        $this->detectedLinks();
        $this->detectedImages();
        $this->detectedTextPlain();
        $this->addImgOpen();

        $campaignLang->setErrors($this->errors);
        $campaignLang->setIsValid($this->isValid);

        $this->em->flush();

        $this->em->getRepository(Campaign::class)->updateStateAndIsValid($campaignLang->getCampaign());
    }

    private function getElementsByTagHref(): array
    {
        preg_match_all('/<a.*href=[\'"]{1}(.*)[\'"]{1}/iU', $this->htmlOrigin, $matches);

        if (isset($matches[1])) {
            $hrefs = [];
            foreach ($matches[1] as $url) {
                if (trim($url) == '#' || strlen(trim($url)) === 0) {
                    continue;
                }

//                $urls[] = str_replace('&amp;', '&', $url);
                $hrefs[] = $url;
            }

            return $hrefs;
        }

        return [];
    }

    private function getElementsByTagSource(): array
    {
        $sources = [];

        preg_match_all('/<img.*src=[\'"]{1}(.*)[\'"]{1}/iU', $this->htmlOrigin, $matches);

        foreach ($matches[1] as $source) {
            $sources[] = $source;
        }

        return $sources;
    }

    private function detectedLinks(): void
    {
        $urls = $this->getElementsByTagHref();

        $a = 0;

        $twigReplace = function (string $text) {
            return str_replace(' ', '', $text);
        };

        foreach ($urls as $urlOrigin) {
            $urlFilter = str_replace('&amp;', '&', trim($urlOrigin));

            if ($this->em->getRepository(LinkCampaignLang::class)->findOneBy([
                'campaignLang' => $this->campaignLang,
                'urlOrigin' => $urlOrigin,
            ])) {
                continue;
            }

            $isHttpError = false;

//            $aElementFilter = trim(str_replace('&amp;', '&', $urlOrigin));
//            $aElementFilter = filter_var($aElementFilter, FILTER_SANITIZE_URL);

            $code = null;

            if (str_starts_with(strtolower($urlFilter), 'mailto:')) {
                $code = LinkType::CODE_MAILTO;

                $email = substr(strtolower($urlFilter), 8);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->addError('lt.errors.link.mailto', ['email' => $urlOrigin . '--' . $email]);
                }
            } elseif ('{{preview}}' === $twigReplace($urlFilter)) {
                $code = LinkType::CODE_PREVIEW;
            } elseif ('{{unsubscribe}}' === $twigReplace($urlFilter)) {
                $code = LinkType::CODE_UNSUBSCRIBE;
            } elseif (filter_var($urlFilter, FILTER_VALIDATE_URL) && str_starts_with($urlFilter, 'http')) {
                $code = LinkType::CODE_LINK;

                if (strlen($urlFilter) <= 10) {
                    $this->addError('lt.errors.link.invalid', ['link' => $urlOrigin]);
                    $isHttpError = true;
                } else {
                    try {
                        $response = $this->client->request('GET', $urlFilter);

                        if ($response->getStatusCode() >= 300) {
                            $this->addError('lt.errors.link.broken', [
                                'link' => $urlOrigin,
                                'message' => $response->getStatusCode() . ' | ' . $response->getInfo()
                            ]);
                            $isHttpError = true;
                        }
                    } catch (Exception $e) {
                        $this->addError('lt.errors.link.broken', [
                            'link' => $urlOrigin,
                            'message' => $e->getMessage()
                        ]);
                        $isHttpError = true;
                    }
                }
            }

            $linkType = $this->em->getRepository(LinkType::class)->findOneBy([
                'code' => $code,
            ]);

            $linkCampaignLang = $this->em->getRepository(LinkCampaignLang::class)->findOneBy([
                'campaignLang' => $this->campaignLang,
                'urlOrigin' => $urlOrigin,
            ]);

            if (!$linkCampaignLang) {
                $a++;

                $linkCampaignLang = new LinkCampaignLang();
                $linkCampaignLang->setCampaignLang($this->campaignLang);
                $linkCampaignLang->setUrlOrigin($urlOrigin);
                $linkCampaignLang->setNum($a);
                $linkCampaignLang->setCreated(date_create()); //bug

                $this->em->persist($linkCampaignLang);
            }

            $linkCampaignLang->setLinkType($linkType);
            $linkCampaignLang->setUrlOrigin($urlOrigin);
            $linkCampaignLang->setIsHttpError($isHttpError);
        }

        $this->em->getRepository(LinkCampaignLang::class)->deleteByNum($this->campaignLang, $a);
    }

    private function detectedImages(): void
    {
        $sources = $this->getElementsByTagSource();

        $a = 0;
        foreach ($sources as $source) {
            $a++;

            /** @var Image $image */
            $image = $this->em->getRepository(Image::class)->findOneBy([
                'campaignLang' => $this->campaignLang,
                'num' => $a,
            ]);

            if (!$image) {
                $image = new Image();
                $image->setCampaignLang($this->campaignLang);
                $image->setNum($a);

                $this->em->persist($image);
            }

            $image->setUrlOrigin($source);

            try {
                $file = strrchr($source, '/');
                $response = $this->client->request('GET', $source);
                $filename = $this->directory->urlCampaignLang($this->campaignLang, $file);
                $image->setUrl($filename);

                if ($response->getStatusCode() === 200) {
                    if (str_contains($response->getHeaders()['content-type'][0], 'image/')) {
                        try {
                            $this->fs->dumpFile($this->directory->dirCampaignLang($this->campaignLang, $file), $response->getContent());
//                            echo('<hr>A: ' . $filename);
//                            echo('<hr>B: ' . $this->directory->dirCampaignLang($this->campaignLang, $file));
//                            die;
                        } catch (Exception $e) {
                            $this->addError('lt.errors.img.dump', ['message' => $e->getMessage()]);
                            $image->setIsHttpError(true);
                        }

                        $this->htmlOrigin = str_replace($source, $filename, $this->htmlOrigin);
                    }
                }
            } catch (Exception $e) {
//                $e->getMessage();

                continue;
            }

            $a++;
        }

        $this->em->getRepository(Image::class)->deleteByNum($this->campaignLang, $a);
    }

    private function detectedTextPlain()
    {
        if (!$this->campaignLang->getTextPlain() && $this->campaignLang->getTextHtml()) {
            if ($textPlain = (new Html2Text($this->campaignLang->getTextHtml()))->getText()) {
                $this->campaignLang->setTextPlain($textPlain);
            }
        }
    }

    private function addImgOpen(): void
    {
        $openTwigVar = '{{' . Directory::NAME_OPEN_TWIG . '}}';

        if (false !== stristr($this->htmlOrigin, '</body>')) {
            str_ireplace('</body>', $openTwigVar, $this->htmlOrigin);
        } else {
            $this->htmlOrigin = $this->htmlOrigin . "
 " . $openTwigVar;
        }
    }

    /**
     * @todo getBddIdentities et array
     */
    private function getContext(CampaignLang $campaignLang, Recipient $recipient, string $template): ?string
    {
        if (!$template) {
            return '';
        }

        $parameterBag = new ParameterBag();
//        $parameterBag->add($recipient->getBddIdentities());
//        $parameterBag->set('language', $campaignLang->getLanguage());
        $parameterBag->set('recipient', $recipient);

        $event = new ContextTemplateEvent($campaignLang, $recipient, $this->twig, $parameterBag);

        if (!$this->twigLoad) {
            $this->eventDispatcher->dispatch($event, $event::TWIG);

            $this->twigLoad = true;
        }

        $this->eventDispatcher->dispatch($event, $event::NAME);

        return $this->twig->createTemplate($template)->render($parameterBag->all());
    }

    public function subjectView(CampaignLang $campaignLang, Recipient $recipient): string
    {
        return $this->getContext($campaignLang, $recipient, $campaignLang->getSubject());
    }

    public function htmlView(CampaignLang $campaignLang, Recipient $recipient): string
    {
        return $this->getContext($campaignLang, $recipient, $campaignLang->getTextHtml());
    }

    /**
     * @deprecated
     * @todo
     * Identique à htmlView >> ok avec HtmDomAnalyse
     */
    public function htmlWithSubjectView(CampaignLang $campaignLang, Recipient $recipient): string
    {
        return $this->htmlView($campaignLang, $recipient);
    }

    public function textView(CampaignLang $campaignLang, Recipient $recipient): string
    {
        return $this->getContext($campaignLang, $recipient, $campaignLang->getTextPlain());
    }
}
