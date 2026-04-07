<?php

namespace Nicotec\EmailingBundle\EmailMarketing\List;

use Mailgun\Mailgun;
use Mailgun\Model\Suppression\Bounce\IndexResponse as IndexResponseBounce;
use Mailgun\Model\Suppression\Complaint\IndexResponse as IndexResponseComplaint;
use Nicotec\EmailingBundle\EmailMarketing\AbstractList;
use Nicotec\EmailingBundle\Entity\Bounce;
use Symfony\Component\Mailer\Bridge\Mailgun\Transport\MailgunSmtpTransport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\MailerInterface;

class MailgunEmailMarketing extends AbstractList
{
    const SLUG = 'mailgun';
    const SPF_DOMAIN = 'include:mailgun.org';
    const API_MAX_RESULT = 1000;

    private ?Mailgun $instanceMailgun = null;

    public function getSlug(): string
    {
        return self::SLUG;
    }

    public function getSpfDomain(): string
    {
        return self::SPF_DOMAIN;
    }

    public function create(): Mailgun
    {
        if (!$this->instanceMailgun) {
            $this->instanceMailgun = Mailgun::create($this->getDomain()->getEmailMarketingApiKey(), 'https://api.eu.mailgun.net');
        }

        return $this->instanceMailgun;
    }

    public function updateDomain()
    {
        $domainProvider = $this->create()->domains()->show($this->getDomain()->getName());

        if ($domainProvider->getDomain() !== null) {
            $dpd = $domainProvider->getDomain();
            $isValid = $dpd->getState() === 'active';

            $this->getDomain()
                ->setEmailMarketingSmtpUsername($dpd->getSmtpUsername())
                ->setEmailMarketingSmtpPassword($dpd->getSmtpPassword())
                ->setIsEmailMarketingValid($isValid)
                ->setCreatedDist($dpd->getCreatedAt());

            $this->getEntityManager()->flush();

            $this->output?->writeln('<comment>UpdateDomain: ' . $this->getDomain()->getName() . '</comment>');
        }
    }

    public function getBounces(): IndexResponseBounce
    {
        $bounces = $this->create()->suppressions()->bounces();
        $bouncesIndex = $bounces->index($this->getDomain()->getName(), self::API_MAX_RESULT);

        foreach ($bouncesIndex->getItems() as $item) {
            $this->output?->writeln('<comment> Bounce >>> ' . $item->getAddress() . ' / ' . $item->getCode() . '</comment>');
        }

        $this->output?->writeln('<info>COUNT Bounces: ' . count($bouncesIndex->getItems()) . '</info>');

        return $bouncesIndex;
    }

    public function updateBounces($delete = false): int
    {
        $bouncesIndex = $this->getBounces();
        $a = 0;

        $bounceRepository = $this->getEntityManager()->getRepository(Bounce::class);

        foreach ($bouncesIndex->getItems() as $item) {
            $bounceRepository->addBounce(
                $this->getDomain(),
                $item->getAddress(),
                $item->getCreatedAt(),
                $item->getCode(),
                $item->getError()
            );

            if ($delete) {
                $this->create()->suppressions()->bounces()->delete($this->getDomain()->getName(), $item->getAddress());
            }

            $a++;
        }

        $this->output?->writeln('<info>Update Bounces END nb: ' . $a . '</info>');

        $this->updateToBdd();

        return $a;
    }

    public function getComplaints(): IndexResponseComplaint
    {
        $complaints = $this->create()->suppressions()->complaints();
        $complaintsIndex = $complaints->index($this->getDomain()->getName(), self::API_MAX_RESULT);

        foreach ($complaintsIndex->getItems() as $item) {
            $this->output?->writeln('<comment>Complaint >>> ' . $item->getAddress() . '</comment>');
        }

        $this->output?->writeln('<info>COUNT Complaints: ' . count($complaintsIndex->getItems()) . '</info>');

        return $complaintsIndex;
    }

    public function updateComplaints($delete = false): int
    {
        $complaintsUpdate = $this->getComplaints();
        $a = 0;

        $bounceRepository = $this->getEntityManager()->getRepository(Bounce::class);

        foreach ($complaintsUpdate->getItems() as $item) {
            $bounceRepository->addBounce(
                $this->getDomain(),
                $item->getAddress(),
                $item->getCreatedAt(),
                null,
                null,
                true
            );

            if ($delete) {
                $this->create()->suppressions()->complaints()->delete($this->getDomain()->getName(), $item->getAddress());
            }

            $a++;
        }

        $this->output?->writeln('<info>Update Complaints END nb: ' . $a . '</info>');

        $this->updateToBdd();

        return $a;
    }

    public function mailer(): MailerInterface
    {
        $transport = new MailgunSmtpTransport($this->getDomain()->getEmailMarketingSmtpUsername(),
            $this->getDomain()->getEmailMarketingSmtpPassword(),
            'eu');

        return new Mailer($transport);
    }
}
