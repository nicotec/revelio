<?php

namespace Nicotec\ShareholderBundle\Services\Search\Emails;

use Nicotec\CrmBundle\Services\Search\Emails\AbstractSearchEmails;
use Nicotec\CrmBundle\Services\Search\Emails\SearchEmailsInterface;

class SearchEmailsShareholder extends AbstractSearchEmails
{

    public function execute(): self
    {
        return $this;
    }


}
