<?php

namespace Nicotec\EmailingBundle\EmailMarketing;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Bounce;
use PhpImap\IncomingMail;

/**
 * https://github.com/twisted1919/bounce-handler/blob/master/BounceHandler/BounceHandler.php
 * https://github.com/twisted1919/bounce-handler/blob/master/BounceHandler/rules.php
 * https://www.vbout.com/blog/email-bounce-codes-list/
 * https://www.mailinblack.com/
 */
class BounceDetect
{
    const CODE_ABSENCE = '6.1.0';
    const CODE_DEAD = '6.2.0';
    const CODE_TO_CONFIRM = '6.3.0';

    const exNotBeDelivereds = [
        'could not be delivered',
        'cannot be delivered',
        'mail delivery failed',
        'is not valid',
        'failure notice',
        'warning: message',
        'delivery status notification',
        'delivery failure',
        'delivery problem',
        'returned mail',
        'undeliverable',
        'returned mail',
        'delivery errors',
        'mail status report',
        'mail system error',
        'failure delivery',
        'delivery notification',
        'delivery has failed',
        'undelivered mail',
        'returned email',
        'returning message to sender',
        'returned to sender',
        'message delayed',
        'mdaemon notification',
        'mailserver notification',
        'mail delivery system',
        'mail transaction failed',
        'mailbox unavailable',
        'this is a permanent error',
        'unknown mail address',
        'wasn\'t able to deliver your message',
        'was not delivered',
        'wasn\'t delivered',
    ];

    const exTimeExpireds = [
        'time expired',
        'timed out',
    ];

    const exAbsence = [
        'vacances',
        'vacation',
        'absence',
        'absent',
    ];

    const exDead = [
        'decede',
        'mort',
        'deceased',
        'dead',
    ];

    const exToConfirm = [
        'mailinblack',
    ];

    private IncomingMail $incomingMail;
    private ?string $incomingMailTo;
    private ?string $body;
    private array $finalRecipients = [];
    private ?string $statusCode;
    private ?string $info;
    private bool $isStandBy = false;
    private bool $isAddressBdd = false;
    private ?string $addressBounce;

    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function detect(IncomingMail $incomingMail): void
    {
        //reset
        $this->incomingMail = $incomingMail;
        $this->incomingMailTo = key($incomingMail->to);
        $this->finalRecipients = [];
        $this->statusCode = null;
        $this->info = null;
        $this->isStandBy = false;
        $this->isAddressBdd = false;
        $this->addressBounce = null;

        $textPlain = $this->filter($incomingMail->textPlain);
        $textHtml = $this->filter($incomingMail->textPlain);
        $this->body = (strlen($textPlain) > 0) ? $textPlain : $textHtml;

        //email
        if (preg_match('/Final-Recipient:(.*);(.*)/i', $this->body, $matches)) {
            if (filter_var(trim($matches[2]), FILTER_VALIDATE_EMAIL)) {
                $this->addFinalRecipient($matches[2]);
            }
        }

        if (count($this->getFinalRecipients()) === 0
            && false !== preg_match_all('`\w(?:[-_.]?\w)*@\w(?:[-_.]?\w)*\.(?:[a-z]{2,4})`', $this->body, $matches)) {
            foreach ($matches[1] as $email) {
                $this->addFinalRecipient($email);
            }
        }

        //status
        if (preg_match('/(?<=status:\s)([245]{1}\.[0-9]{1}\.[0-9]{1,2})/i', $this->body, $matches)) {
            $this->setStatusCode($matches[1]);
        }

        if (!$this->getStatusCode()) {
            if (preg_match('/(?<![\d\.]{1})([245]{1}\.[0-9]{1}\.[0-9]{1,2})(?![\d\.]{1})/i', $this->body, $matches)) {
                $this->setStatusCode($matches[1]);
            }
        }

        if (!$this->getStatusCode()) {
            $this->setStatusCode($this->getStatusTimeOut($this->body));
        }

        if (!$this->getStatusCode()) {
            $this->setStatusCode($this->getStatusDefault($this->body));
        }

        if (!$this->getStatusCode()) {
            if (preg_match('/(?<![\d\.]{1})([5]{1}[0-9]{1}[0-9]{1,2})(?![\d\.]{1})/i', $this->body, $matches)) {
                $this->setStatusCode($matches[1]);
            }
        }

        if (!$this->getStatusCode()) {
            if (preg_match('/(?<![a-z\-]{1})(spam)(?![a-z]{1})/i', $this->body, $matches)) {
                $this->setStatusCode('5.7.1');
            }
        }

        if (preg_match('/Diagnostic-Code:(.*)/i', $this->body, $matches)) {
            $exMatches = explode(';', $matches[1], 2);
            foreach ($exMatches as $exMatche) {
                if (preg_match('/ ([0-9]{1}\.[0-9]{1}\.[0-9]{1,2})(.*)/i', $exMatche, $matcheBs)) {
                    if (!$this->getStatusCode()) {
                        $this->setStatusCode($matcheBs[1]);
                    }

                    $this->info = trim($matcheBs[2]);
                }
            }
        }

        //code EX
        $adEx = function (array $ex, string $code, bool $isStandBy) use ($incomingMail) {
            if (!$this->getStatusCode()) {
                if (preg_match('/' . implode('|', $ex) . '/', $this->body)) {
                    $this->setStatusCode($code);
                    $this->isStandBy = $isStandBy;

                    return;
                }
            }
        };

        $isSenderAddressExist = $this->em->getRepository(Bounce::class)->isAddressExist($incomingMail->senderAddress);
        $isFinalAddressExist = $this->em->getRepository(Bounce::class)->isAddressExist($this->getFinalRecipient());

        if ($isSenderAddressExist || $isFinalAddressExist) {
            $this->isAddressBdd = true;
        }

        if ($isSenderAddressExist) {
            $this->addressBounce = $incomingMail->senderAddress;

            $adEx(self::exAbsence, self::CODE_ABSENCE, false);
            $adEx(self::exDead, self::CODE_DEAD, true);
        } else {
            $this->addressBounce = $this->getFinalRecipient();
        }

        $adEx(self::exToConfirm, self::CODE_TO_CONFIRM, true);

        if (!$this->getStatusCode()) {
            if ($isSenderAddressExist) {
                $this->isStandBy = true;
            } else {
                $body = str_ireplace(array_merge($this->getFinalRecipients(), [$this->incomingMailTo]), '', $this->body);

                if (preg_match('/(https?|ftp|ssh|mailto):\/\/[a-z0-9\/:%_+.,\#?!@&=-]+/mi', $body)
                    || preg_match('/\w(?:[-_.]?\w)*@\w(?:[-_.]?\w)*\.(?:[a-z]{2,4})/mi', $body)
                ) {
                    $this->isStandBy = true;
                }
            }
        }
    }

    private function getStatusDefault($subject): ?string
    {
        $subject = preg_replace("#([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3})#", "", strtolower($subject));
        $subject = preg_replace("#\n#", "", strtolower($subject));
        $subject = preg_replace("#\r|\t#", " ", strtolower($subject));

        if (preg_match('/' . implode('|', self::exNotBeDelivereds) . '/', $subject)) {
            return '5.0.0';
        }

        return false;
    }

    private function getStatusTimeOut($subject): ?string
    {
        $subject = preg_replace("#\n#", "", strtolower($subject));
        $subject = preg_replace("#\r|\t#", " ", strtolower($subject));

        if (preg_match('/' . implode('|', self::exTimeExpireds) . '/', $subject)) {
            return '4.0.0';
        }

        return false;
    }

    public function getAddressBounce(): ?string
    {
        return $this->addressBounce;
    }

    public function updateBounce(Bounce $bounce): void
    {
        if ($this->isAddressBdd()) {
            $this->em->getRepository(Bounce::class)->updateBounceInCampaign($bounce);
            $this->em->getRepository(Bounce::class)->updateBounceInBdd($bounce);
        }
    }

    public function getBody(): ?string
    {
        return $this->body;
    }

    public function isAddressBdd(): bool
    {
        return $this->isAddressBdd;
    }

    public function addFinalRecipient(string $address): void
    {
        $address = trim(strtolower($address));

        if (filter_var($address, FILTER_VALIDATE_EMAIL)
            && $address !== $this->incomingMailTo) {
            $this->finalRecipients[] = $address;
        }
    }

    public function getFinalRecipients(): array
    {
        return $this->finalRecipients;
    }

    public function getFinalRecipient(int $key = 0): ?string
    {
        if (isset($this->finalRecipients[$key])) {
            return $this->finalRecipients[$key];
        }

        return null;
    }

    private function setStatusCode(?string $statusCode): void
    {
        $statusCode = substr(trim($statusCode), 0, 5);

        if (strlen($statusCode) === 3) {
            $statusCode = substr($statusCode, 0, 1) . '.'
                . substr($statusCode, 1, 1) . '.'
                . substr($statusCode, 2, 1);
        }

        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): ?string
    {
        if (strlen($this->statusCode) > 1) {
            return $this->statusCode;
        }

        return null;
    }

    public function isStatusCodeHard(): bool
    {
        $c = substr($this->statusCode, 0, 1);

        if ($c === '5') {
            return true;
        }

        return false;
    }

    public function isStatusCodeSoft(): bool
    {
        $c = substr($this->statusCode, 0, 1);

        if ($c === '4') {
            return true;
        }

        return false;
    }

    public function isStatusCodeAbsence(): bool
    {
        if ($this->statusCode === self::CODE_ABSENCE) {
            return true;
        }

        return false;
    }

    public function isStatusCodeDead(): bool
    {
        if ($this->statusCode === self::CODE_DEAD) {
            return true;
        }

        return false;
    }

    public function isStatusCodeToConfirm(): bool
    {
        if ($this->statusCode === self::CODE_TO_CONFIRM) {
            return true;
        }

        return false;
    }

    public function getStatusInfo(): ?string
    {
        return $this->info;
    }

    public function isStandBy(): bool
    {
        return $this->isStandBy;
    }

    private function filter(?string $text): string
    {
        $text = preg_replace('#Ç#', 'C', $text);
        $text = preg_replace('#ç#', 'c', $text);
        $text = preg_replace('#[èéêë]#', 'e', $text);
        $text = preg_replace('#[ÈÉÊË]#', 'E', $text);
        $text = preg_replace('#[àáâãäå]#', 'a', $text);
        $text = preg_replace('#[ÀÁÂÃÄÅ]#', 'A', $text);
        $text = preg_replace('#[ìíîï]#', 'i', $text);
        $text = preg_replace('#[ÌÍÎÏ]#', 'I', $text);
        $text = preg_replace('#[ðòóôõö]#', 'o', $text);
        $text = preg_replace('#[ÒÓÔÕÖ]#', 'O', $text);
        $text = preg_replace('#[ùúûü]#', 'u', $text);
        $text = preg_replace('#[ÙÚÛÜ]#', 'U', $text);
        $text = preg_replace('#[ýÿ]#', 'y', $text);
        $text = preg_replace('#Ý#', 'Y', $text);

        return strtolower(trim($text));
    }
}
