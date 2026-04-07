<?php

namespace Nicotec\EventBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EventBundle\Entity\Config;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

class Recaptcha
{
    const RECAPTCHA_URL = 'https://www.google.com/recaptcha/api/siteverify';
    const RECAPTCHA_REQUEST_NAME = 'recaptcha';

    private Request $request;
    private ?string $error;
    private Config $config;

    public function __construct(private EntityManagerInterface $em, RequestStack $requestStack)
    {
        $this->request = $requestStack->getCurrentRequest();
        $this->config = $this->em->getRepository(Config::class)->getConfigCurrent();
    }

    public function getRecaptchaKeyPublic(): ?string
    {
        return $this->config->getRecaptchaKeyPublic();
    }

    private function getRecaptchaKeySecret(): ?string
    {
        return $this->config->getRecaptchaKeySecret();
    }

    public function isValid(): bool
    {
        if (!$this->getRecaptchaKeyPublic() || !$this->getRecaptchaKeySecret()) {
            return true;
        }

        $post = self::RECAPTCHA_URL . "?" .
            "secret=" . $this->getRecaptchaKeySecret() .
            "&response=" . $this->request->get(self::RECAPTCHA_REQUEST_NAME) .
            "&remoteip=" . $this->request->getClientIp();

        $json = @json_decode(@file_get_contents($post), true);

        if (isset($json['success'])) {
            return true;
        }

        if (isset($json['error'])) {
            $this->error = $json['error'];
            return false;
        }

        return false;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
