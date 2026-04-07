<?php

namespace Nicotec\MailboxBundle\Workbook;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\SpamRule;

/**
 * Filtre Spam
 * @todo si email anti-daté -> spam
 */
class RuleWorkbook
{
    private $rules = [];
    private $fromAddress;
    private $subject;
    private $bodyHtml;
    private $bodyText;
    private $dateReception;
    private $spamInfo = null;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->generateRules();
    }

    private function generateRules(): void
    {
        $types = ['authorize', 'spam'];

        foreach ($types as $type) {
            $this->rules[$type]['domains'] = [];
            $this->rules[$type]['emails'] = [];
            $this->rules[$type]['subjects'] = [];
            $this->rules[$type]['bodys'] = [];
            $this->rules['preg_match'][$type]['subjects'] = null;
            $this->rules['preg_match'][$type]['bodys'] = null;
        }

        $spamRules = $this->em->getRepository(SpamRule::class)->findAll();

        /** @var SpamRule $spamRule */
        foreach ($spamRules as $spamRule) {
            $type = $spamRule->getIsSpam() ? $types[1] : $types[0];

            if ($spamRule->getAddress()) {
                if (substr($spamRule->getAddress(), 0, 1) === '@') {
                    $this->rules[$type]['domains'][] = $this->filter($spamRule->getAddress());
                } else {
                    $this->rules[$type]['emails'][] = $this->filter($spamRule->getAddress());
                }
            } else {
                if ($spamRule->getTermSubject()) {
                    $this->rules[$type]['subjects'][] = $this->filter($spamRule->getTermSubject());
                }

                if ($spamRule->getTermContent()) {
                    $this->rules[$type]['bodys'][] = $this->filter($spamRule->getTermContent());
                }
            }
        }

        foreach ($types as $type) {
            if ($pma = $this->rules[$type]['subjects']) {
                $this->rules['preg_match'][$type]['subjects'] = '/' . implode('|', $pma) . '/';
            }

            if ($pma = $this->rules[$type]['bodys']) {
                $this->rules['preg_match'][$type]['bodys'] = '/' . implode('|', $pma) . '/';
            }
        }


        $this->em->clear(SpamRule::class);
    }

    public function getRules(): array
    {
        return $this->rules;
    }

    public function ini(?string $fromAddress,
                        ?string $subject,
                        ?string $bodyHtml,
                        ?string $bodyText,
                        ?\DateTimeInterface $dateReception): self
    {
        $this->fromAddress = $this->filter($fromAddress);
        $this->subject = $this->filter($subject);
        $this->bodyHtml = $this->filter($bodyHtml);
        $this->bodyText = $this->filter($bodyText);
        $this->dateReception = $dateReception;
        $this->spamInfo = null;

        $this->isValidEmailFrom();

        if (!$this->isSpam() && !$this->isAuthorize()) {
            $this->isValidText();
        }

        if (!$this->isSpam() && !$this->isAuthorize()) {
            $this->isRuleAuthorize();
        }

        return $this;
    }

    public function isSpam(): bool
    {
        if (substr($this->spamInfo, 0, 5) == 'spam.') {
            return true;
        }

        return false;
    }

    public function isAuthorize(): bool
    {
        if (substr($this->spamInfo, 0, 10) == 'authorize.') {
            return true;
        }

        return false;
    }

    private function filter(?string $txt)
    {
        if ($txt) {
            $txt = str_replace(' ', '', strip_tags(strtolower(trim($txt))));
            $txt = htmlentities($txt, ENT_NOQUOTES, 'utf-8');
            $txt = preg_replace('#&([A-za-z])(?:acute|cedil|caron|circ|grave|orn|ring|slash|th|tilde|uml);#', '\1', $txt);
            $txt = preg_replace('#&([A-za-z]{2})(?:lig);#', '\1', $txt);
            $txt = preg_replace('#&[^;]+;#', '', $txt);
        }

        return $txt;
    }

    public function getSpamInfo(): ?string
    {
        return $this->spamInfo;
    }

    private function isValidEmailFrom(): bool
    {
        if (false === filter_var($this->fromAddress, FILTER_VALIDATE_EMAIL)) {
            $this->spamInfo = 'spam.email.invalid';

            return false;
        } elseif (substr_count(stristr($this->fromAddress, '@'), '.') > 2) {
            $this->spamInfo = 'spam.domain.invalid';

            return false;
        } elseif (preg_match("#[0-9]{3}#", substr(stristr($this->fromAddress, '@'), 1))) {
            $this->spamInfo = 'spam.domain.number';

            return false;
        }

        return true;
    }

    private function isValidText(): bool
    {
        $bodyHtmlFilter = preg_replace('#[^[:alnum:] ]#', '', $this->bodyHtml);
        $bodyTextFilter = preg_replace('#[^[:alnum:] ]#', '', $this->bodyText);

        if (strlen($bodyHtmlFilter) < 10 && strlen($bodyTextFilter) < 10) {
            $this->spamInfo = 'spam.text.null';

            return false;
        }

        $isNoAlnum = function ($text) {
            $t1 = strlen(preg_replace('#[^[:alnum:] ]#', '', $text));
            $t2 = strlen($text);

            if ($t1 < $t2 / 2) {
                return true;
            }

            return false;
        };

        if ($this->bodyHtml) {
            if ($isNoAlnum($this->bodyHtml)) {
                $this->spamInfo = 'spam.text.no_alnum_html';

                return false;
            }
        }

        if ($this->bodyText) {
            if ($isNoAlnum($this->bodyText)) {
                $this->spamInfo = 'spam.text.no_alnum_text';

                return false;
            }
        }

        return true;
    }

    private function isRuleAuthorize(): bool
    {
        if (in_array($this->fromAddress, $this->rules['authorize']['emails'])) {
            $this->spamInfo = 'authorize.email.authorize';

            return true;
        }

        if (in_array($this->fromAddress, $this->rules['spam']['emails'])) {
            $this->spamInfo = 'spam.email.spam';

            return false;
        }

        if (in_array(stristr($this->fromAddress, '@'), $this->rules['authorize']['domains'])) {
            $this->spamInfo = 'authorize.domain.authorize';

            return true;
        }

        if (in_array(stristr($this->fromAddress, '@'), $this->rules['spam']['domains'])) {
            $this->spamInfo = 'spam.domain.spam';

            return false;
        }

        if ($pma = $this->rules['preg_match']['authorize']['subjects']) {
            if (preg_match_all($pma, $this->subject, $matches) > 0) {
                $this->spamInfo = 'authorize.text.subject.matches[' . $matches[0][0] . ']';

                return true;
            }
        }

        if ($pma = $this->rules['preg_match']['spam']['subjects']) {
            if (preg_match_all($pma, $this->subject, $matches) > 0) {
                $this->spamInfo = 'spam.text.subject.matches[' . $matches[0][0] . ']';

                return false;
            }
        }

        if ($pma = $this->rules['preg_match']['authorize']['bodys']) {
            if (preg_match_all($pma, $this->bodyHtml . $this->bodyText, $matches) > 0) {
                $this->spamInfo = 'authorize.text.body.matches[' . $matches[0][0] . ']';

                return true;
            }
        }

        if ($pma = $this->rules['preg_match']['spam']['bodys']) {
            if (preg_match_all($pma, $this->bodyHtml . $this->bodyText, $matches) > 0) {
                $this->spamInfo = 'spam.text.body.matches[' . $matches[0][0] . ']';

                return false;
            }
        }

        return true;
    }
}
