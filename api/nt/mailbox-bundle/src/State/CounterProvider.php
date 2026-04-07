<?php

namespace Nicotec\MailboxBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\MailboxBundle\Entity\Account;
use Nicotec\MailboxBundle\Entity\Custom\Counter;
use Nicotec\MailboxBundle\Entity\Custom\CounterLabel;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\Label;

class CounterProvider implements ProviderInterface
{
    public function __construct(private EntityManagerInterface $om)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Counter
    {
        /** @todo id = Uuid -> Account | id = 'all' */
        $counter = new Counter();
        $counter->id = $uriVariables['id'];

        $this->setData($counter);

        return $counter;
    }

    public function getItem(string $resourceClass, $id, string $operationName = null, array $context = [])
    {
    }

    private function setData(Counter $counter): void
    {
        $labelCounter = null;

        if ($counter->id === 'all') {
            $accounts = $this->om->getRepository(Account::class)->findAll();
        } else {
            $accounts[] = $labelCounter = $this->om->getRepository(Account::class)->find($counter->id);
        }

        foreach ($accounts as $account) {
            $allCounters = $this->om->getRepository(Email::class)->counters($account);

            foreach ($allCounters as $index => $sum) {
                $counter->$index += $sum;
            }
        }

        $allCountLabels = $this->om->getRepository(Label::class)->counters($labelCounter);

        $cls = [];
        foreach ($allCountLabels as $allCountLabel) {
            $clo = new CounterLabel();
            $clo->id = $allCountLabel['id'];
            $clo->count = $allCountLabel['count'];
            $clo->name = $allCountLabel['name'];

            $cls[] = $clo;
        }

        if ($cls) {
            $counter->counterLabels = $cls;
        }
    }
}
