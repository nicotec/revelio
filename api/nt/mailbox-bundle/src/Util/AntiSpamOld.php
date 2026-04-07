<?php

namespace Nicotec\MailboxBundle\Util;

use Nicotec\MailboxBundle\Manager\MailboxManager;
use Nicotec\MailboxBundle\Model\Spam;
use Symfony\Component\HttpFoundation\ParameterBag;

/**
 * @deprecated
 */
class AntiSpamOld
{
    private $mm;
    private $spams = [];
    private $errors;

    public function __construct(MailboxManager $mm)
    {
        $this->mm = $mm;
        $this->errors = new ParameterBag();
    }

    public function getSpams($isAuthorize)
    {
        if (!isset($this->spams['_' . $isAuthorize])) {
            $this->spams['_' . $isAuthorize] = $this->mm->getRepository(Spam)->getArrayResultBy($isAuthorize);
        }

        return $this->spams['_' . $isAuthorize];
    }

    /**
     * @return ParameterBag
     */
    public function getErrors()
    {
        return $this->errors;
    }

    public function isSpamDetecte($email, $subject, $bodyHtml, $body)
    {
        $eEmail = strtolower(trim($email));
        $eSubject = strtolower(trim($subject));
        $eBodyHtml = strtolower(trim($bodyHtml));
        $eBody = strtolower(trim($body));

        $isOk = $this->detecteSpamByAuthorize(true, $eEmail, $eSubject, $eBodyHtml, $eBody);
        if ($isOk) {
            //valider comme non spam
            return false;
        } else {
            //boolean: true->spam / false->ok
            return $this->detecteSpamByAuthorize(false, $eEmail, $eSubject, $eBodyHtml, $eBody);
        }
    }

    private function isValidEmail($email)
    {
        return filter_var('aaa' . $email, FILTER_VALIDATE_EMAIL);
    }

    private function detecteSpamByAuthorize($isAuthorize, $eEmail, $eSubject, $eBodyHtml, $eBody)
    {
        /* @var $fs Spam */
        foreach ($this->getSpams($isAuthorize) as $fs) {
            $fsEmail = strtolower(trim($fs['email']));
            $fsSubject = strtolower(trim($fs['subject']));
            $fsBody = strtolower(trim($fs['body']));

            $isResult = $this->isSpamFilter($fsEmail, $fsSubject, $fsBody, $eEmail, $eSubject, $eBodyHtml, $eBody);
            if ($isResult === true) {
                //correspondance trouvée
                return true;
            }
        }

        return false;
    }

    private function isSpamFilter($fsEmail, $fsSubject, $fsBody, $eEmail, $eSubject, $eBodyHtml, $eBody)
    {
        //par domaine et email
        if ($fsEmail) {
            //par domaine
            if ('@' === substr($fsEmail, 0, 1)) {
                $eEmailParse = stristr($eEmail, '@');

                if ($eEmailParse === $fsEmail) {
                    return true;
                }
            } elseif ($fsEmail === $eEmail) {
                return true;
            }
        }

        if ($fsSubject && $eSubject) {
            if (strpos($eSubject, $fsSubject)) {
                return true;
            }
        }

        if ($fsBody && $eBodyHtml) {
            if (strpos($eBodyHtml, $fsBody)) {
                return true;
            }
        }

        if ($fsBody && $eBody) {
            if (strpos($eBody, $fsBody)) {
                return true;
            }
        }

        return false;
    }

    public function getSpamRegles()
    {
        $filters = ['authorize', 'refused'];
        $responses = [];
        $listeRegles = [];

        foreach ($filters as $filter) {
            $listeRegles[$filter]['email']['domaine'] = [];
            $listeRegles[$filter]['email']['simple'] = [];
            $listeRegles[$filter]['text'] = [];
        }

        $spams = $this->mm->getRepository('Spam')->getArrayResultByOrderDesc();

        /* @var $spam Spam */
        foreach ($spams as $spam) {
            $filter = $spam['isAutorise'] ? $filters[0] : $filters[1];

            if ($spam['email']) {
                if (substr($spam['email'], 0, 1) === '@') {
                    $listeRegles[$filter]['email']['domaine'][] = $spam;
                } else {
                    $listeRegles[$filter]['email']['simple'][] = $spam;
                }
            } else {
                $listeRegles[$filter]['text'][] = $spam;
            }
        }

        foreach ($filters as $filter) {
            $responses['domaines' . ucfirst($filter)] = $listeRegles[$filter]['email']['domaine'];
            $responses['emails' . ucfirst($filter)] = $listeRegles[$filter]['email']['simple'];
            $responses['texts' . ucfirst($filter)] = $listeRegles[$filter]['text'];
        }

        return $responses;
    }
}
