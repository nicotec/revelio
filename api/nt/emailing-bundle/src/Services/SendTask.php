<?php

namespace Nicotec\EmailingBundle\Services;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EmailingBundle\Entity\Campaign;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\Recipient;
use Nicotec\EmailingBundle\Mercure\CampaignSendTopic;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;
use Nicotec\EmailingBundle\Util\CampaignStateEnum;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Mime\Address;

class SendTask
{
    const LOOP = 100;

    private array $rapports = [];

    public function __construct(private EntityManagerInterface $em,
                                private DomHtmlAnalyse         $domHtmlAnalyse,
                                private EmailMarketingSelect   $emailMarketingSelect,
                                private KernelInterface        $kernel,
                                private MessageBusEmailing     $busEmailing,
                                private LoggerInterface        $emailingLogger,
                                private string                 $ntEmEmailDevSend,
    )
    {
    }

    public function getRapports(): array
    {
        return $this->rapports;
    }

    public function sendAuto($force = false): void
    {
        $campaigns = $this->em->getRepository(Campaign::class)->stillToSendCampaign($force);

        foreach ($campaigns as $campaign) {
            $this->sendCampaign($campaign->getId(), $force);
        }

        $this->addRapport('info', 'sendAuto OK');
    }

    public function sendCampaign(string $campaignId, $force = false): void
    {
        ini_set('memory_limit', '1G');

        $campaign = $this->em->getRepository(Campaign::class)->find($campaignId);

        if (!$campaign) {
            return;
        }

        $this->busEmailing->publish((new CampaignSendTopic($campaignId))
            ->setIsStart(true)
            ->setNbRecipientTotal($campaign->getCountAddress())
        );

        $this->addRapport('info', $campaign->getId() . ' send campaign start');

        $this->em->getRepository(CampaignLang::class)->getCampaignLangsAndCheck($campaign);
        if (count($campaign->getCampaignLangs()) === 0) {
            $this->addRapport('error', $campaign->getId() . ' count campaignLangs = 0');

            return;
        }

        $recipientExist = $this->em->getRepository(Recipient::class)->getStillToSendRecipients($campaign, 1, 1);
        if (count($recipientExist) === 0) {
            $this->addRapport('error', $campaign->getId() . ' 0 recipient');

            return;
        }

        if (!$campaign->getDomain()) {
            $this->addRapport('error', $campaign->getId() . ' domain no exist');

            return;
        }

        /** @var Domain $domain */
        $domain = $campaign->getDomain();
        if (!$domain->getIsEmailMarketingValid()) {
            $this->addRapport('error', $campaign->getId() . ' domain no valid');

            return;
        } else {
            $this->addRapport('info', $domain->getEmailMarketingName() . ' provider');
        }

        $ems = $this->emailMarketingSelect->getInstance($domain);

//        die('<br>' . $campaign->getState());
        if (($force && $campaign->getState() === CampaignStateEnum::MUST_BE_SENT_FORCE->value)
            || $campaign->getState() === CampaignStateEnum::MUST_BE_SENT->value) {
            $stateOrigin = $campaign->getState();
//            $campaign->setState(CampaignStateEnum::SEND_IS_PROGRESS->value);
//            $this->em->flush();

            foreach ($campaign->getCampaignLangs() as $campaignLang) {
                $this->domHtmlAnalyse->ini($campaignLang);
            }

            $countRecipients = $this->em->getRepository(Recipient::class)->countStillToSendRecipients($campaign);
            $nbPage = ceil($countRecipients / self::LOOP);

            $campaignId = $campaign->getId();

            for ($page = 1; $page <= $nbPage; $page++) {
                $campaign = $this->em->getRepository(Campaign::class)->find($campaignId);
                $recipients = $this->em->getRepository(Recipient::class)->getStillToSendRecipients($campaign, $page, self::LOOP);

                foreach ($recipients as $recipient) {
                    $bounce = $this->em->getRepository(Bounce::class)->getBounce($recipient);

                    if ($bounce) {
                        $recipient->setBounce($bounce);
                        $recipient->setIsFailed(true);

                        continue;
                    }

                    $campaignLang = $this->em->getRepository(CampaignLang::class)->getCampaignLangByRecipient($recipient);

                    if ($this->kernel->isDebug()) {
                        $addressTo = new Address($this->ntEmEmailDevSend);
                    } else {
                        $addressTo = new Address($recipient->getEmail(), trim($recipient->getFirstname() . ' ' . $recipient->getLastname()));
                    }

                    $message = (new TemplatedEmail())
                        ->from(new Address($campaign->getFromAddress(), trim($campaign->getFromFirstname() . ' ' . $campaign->getFromLastname())))
                        /** @todo */
                        ->to($addressTo)
                        ->subject($this->domHtmlAnalyse->subjectView($campaignLang, $recipient));

                    if ($campaignLang->getTextHtml()) {
                        $message->html($this->domHtmlAnalyse->htmlView($campaignLang, $recipient));
                    }

                    if ($campaignLang->getTextPlain()) {
                        $message->text($this->domHtmlAnalyse->textView($campaignLang, $recipient));
                    }

                    if ($campaign->getReplyTo()) {
                        $message->replyTo($campaign->getReplyTo());
                    }

                    if ($recipient->getPriority()) {
                        $message->priority($recipient->getPriority());
                    } elseif ($campaign->getPriority()) {
                        $message->priority($campaign->getPriority());
                    }

                    if ($signer = $ems->getSigner()) {
                        $message = $signer->sign($message);
                    }

                    $isSend = true;

                    try {
//                        $ems->mailer()->send($message);
                    } catch (HandlerFailedException $e) {
                        $recipient->setIsFailed(true);
                        $recipient->setSendInfo($e->getMessage());

                        $isSend = false;
                    }

                    $recipient
                        ->setSendTry($recipient->getSendTry() + 1)
                        ->setIsSend($isSend);

                    if ($isSend) {
                        $recipient->setDateSend(date_create());

//                        $this->addRapport('info', $campaign->getId() . ' isSend TRUE');
                    } else {
                        $this->addRapport('error', $campaign->getId() . ' isSend FALSE');
                    }

                    unset($message);
                }

                $this->em->flush();

                $this->busEmailing
                    ->publish((new CampaignSendTopic($campaignId))
                        ->setNbRecipientTotal($campaign->getCountAddress())
                        ->setNbRecipientSend($page * self::LOOP)
                    );

                $this->em->clear();

//                echo '<br> *:' . __LINE__ . ': ' . $campaignId;
            }

            $this->em->flush();

            $countRecipients = $this->em->getRepository(Recipient::class)->countStillToSendRecipients($campaign);
            $campaign->setState($countRecipients === 0 ? CampaignStateEnum::HAS_BEEN_SENT->value : $stateOrigin);

            $this->em->flush();

            $this->busEmailing
                ->publish((new CampaignSendTopic($campaignId))
                    ->setNbRecipientTotal($campaign->getCountAddress())
                    ->setIsFinish(true)
                );
//            die('<br>F: ' . __LINE__ . ': ' . $campaignId);

            $this->em->clear();
        }
    }

    public function addRapport($tag, $text): void
    {
        $this->emailingLogger->log();
        $this->rapports[][$tag] = $text;
    }

}
