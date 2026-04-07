<?php

namespace Nicotec\EmailingBundle\Services\HtmlAnalyse;

use Doctrine\ORM\EntityManagerInterface;
use DOMDocument;
use DOMElement;
use Exception;
use Html2Text\Html2Text;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\Image;
use Nicotec\EmailingBundle\Entity\LinkCampaignLang;
use Nicotec\EmailingBundle\Entity\LinkType;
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

class DomHtmlAnalyse
{
    private HttpClientInterface $client;
    private Filesystem $fs;
    private array $errors = [];
    private bool $isValid = true;
    private ?DOMDocument $htmlDOM = null;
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

        try {
            $this->htmlDOM = new DOMDocument('1.0', 'UTF-8');
            $this->htmlDOM->loadHTML(mb_convert_encoding($this->campaignLang->getTextHtmlOrigin(), 'HTML-ENTITIES', 'UTF-8'));
        } catch (Exception $e) {
            $this->addError('lt.errors.link.html', ['message' => $e->getMessage()]);

            return;
        }

        $this->detectedLinks();
        $this->detectedImages();
        $this->detectedTextPlain();
        $this->addImgOpen();

        $html = $this->htmlDOM->saveXML();

        $campaignLang->setTextHtml($html);

        $campaignLang->setErrors($this->errors);
        $campaignLang->setIsValid($this->isValid);

        $this->em->flush();

        $this->em->getRepository(Campaign::class)->updateStateAndIsValid($campaignLang->getCampaign());
    }

    private function detectedLinks(): void
    {
        $aElements = $this->htmlDOM->getElementsByTagName('a');

        $a = 0;

        $twigReplace = function (string $text) {
            return str_replace(' ', '', $text);
        };

        /** @var DOMElement $aElement */
        foreach ($aElements as $aElement) {
            if (false === $aElement->hasAttributes()
                && false === $aElement->hasAttribute('href')) {
                continue;
            }

            $urlOrigin = trim($aElement->getAttribute('href'));

            if ($this->em->getRepository(LinkCampaignLang::class)->findOneBy([
                'campaignLang' => $this->campaignLang,
                'urlOrigin' => $urlOrigin,
            ])) {
                continue;
            }

            $isHttpError = false;

//            $aElementFilter = trim(str_replace('&amp;', '&', $urlOrigin));
//            $aElementFilter = filter_var($aElementFilter, FILTER_SANITIZE_URL);

            $aElement->setAttribute('target', '_blank');

            $code = null;

            if (str_starts_with(strtolower($urlOrigin), 'mailto:')) {
                $code = LinkType::CODE_MAILTO;

                $email = substr(strtolower($urlOrigin), 8);
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->addError('lt.errors.link.mailto', ['email' => $urlOrigin . '--' . $email]);
                }
            } elseif ('{{preview}}' === $twigReplace($urlOrigin)) {
                $code = LinkType::CODE_PREVIEW;
            } elseif ('{{unsubscribe}}' === $twigReplace($urlOrigin)) {
                $code = LinkType::CODE_UNSUBSCRIBE;
            } elseif (filter_var($urlOrigin, FILTER_VALIDATE_URL) && str_starts_with($urlOrigin, 'http')) {
                $code = LinkType::CODE_LINK;

                if (strlen($urlOrigin) <= 10) {
                    $this->addError('lt.errors.link.invalid', ['link' => $urlOrigin]);
                    $isHttpError = true;
                } else {
                    try {
                        $response = $this->client->request('GET', $urlOrigin);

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


//            $urlNew = $this->directory->urlLinkCampaignLangByReplace($linkCampaignLang);
//            $urlNew = $this->router->generate(PublicController::RouteNameLink, [
//                'linkCampaignLang' => $linkCampaignLang->getId(),
//                'recipient' => '{{ recipient.id }}',
//            ], UrlGeneratorInterface::ABSOLUTE_PATH);

//            $urlOrigin = str_replace('recipient.id', '{{ recipient.id }}', $urlOrigin);

//            $aElement->setAttribute('href', $urlOrigin);
        }

        $this->em->getRepository(LinkCampaignLang::class)->deleteByNum($this->campaignLang, $a);
    }

    private function detectedImages(): void
    {
        $imgElements = $this->htmlDOM->getElementsByTagName('img');
//die;

        $a = 0;
        /** @var DOMElement $imgElement */
        foreach ($imgElements as $imgElement) {
//            echo '----' . $imgElement->getAttribute('src');

            if (false === $imgElement->hasAttributes()
                && false === $imgElement->hasAttribute('src')) {
                continue;
            }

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

            $image->setUrlOrigin($imgElement->getAttribute('src'));

            try {
                $file = strrchr($imgElement->getAttribute('src'), '/');
                $response = $this->client->request('GET', $imgElement->getAttribute('src'));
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

                        $imgElement->setAttribute('src', $filename);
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
        $img = $this->htmlDOM->createElement('img');
        $img->setAttribute('src', '{{' . Directory::NAME_OPEN_TWIG . '}}');
        $img->setAttribute('alt', 'open mail');

        $body = $this->htmlDOM->getElementsByTagName('body');

        if ((int)$body->count() > 0) {
            $body->item(0)->appendChild($img);
        } else {
            $this->htmlDOM->appendChild($img);
        }
    }

    /**
     * @todo getBddIdentities et array
     */
    private function getContext(CampaignLang $campaignLang, Recipient $recipient, ?string $template = null): ?string
    {
        if (!$template) {
            return 'not found';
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
     */
    public function htmlWithSubjectView(CampaignLang $campaignLang, Recipient $recipient): string
    {
        $html = $this->getContext($campaignLang, $recipient, $campaignLang->getTextHtml());

        $htmlDOM = new DOMDocument('1.0', 'UTF-8');
        $htmlDOM->loadHTML($html);

        $subject = $this->subjectView($campaignLang, $recipient);

        $title = $htmlDOM->createElement('title', htmlspecialchars($subject));
        $htmlDOM->appendChild($title);

        return $htmlDOM->saveXML();
    }

    public function textView(CampaignLang $campaignLang, Recipient $recipient): string
    {
        return $this->getContext($campaignLang, $recipient, $campaignLang->getTextPlain());
    }
}
