<?php

namespace Nicotec\CrmBundle\Services\Search\Emails;

abstract class AbstractSearchEmails implements SearchEmailsInterface
{
    private ?string $text = null;
    private array $results = [];

    public function ini(?string $text): void
    {
        $this->text = $text;

        if ($text) {
            $this->execute();
        }
    }

    protected function getText(): ?string
    {
        return $this->text;
    }

    public function addResults(?array $results)
    {
        if ($results) {
            $this->results = $results;
        }
    }

    public function getResults(): array
    {
        return $this->results;
    }
}
