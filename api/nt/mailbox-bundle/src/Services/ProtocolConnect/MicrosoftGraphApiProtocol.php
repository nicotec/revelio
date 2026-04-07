<?php

namespace Nicotec\MailboxBundle\Services\ProtocolConnect;

use DateInterval;
use DateTime;
use Microsoft\Graph\Graph;
use Microsoft\Graph\Model;
use Nicotec\MailboxBundle\Entity\Email;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\SplFileInfo;

/**
 * https://docs.microsoft.com/fr-fr/graph/api/message-get?view=graph-rest-1.0&tabs=http#response
 */
class MicrosoftGraphApiProtocol extends ProtocolConnectAbstract
{
    const TOKEN_NAME_SESSION = 'graph_access_token_';
    const EXPIRE_SESSION = 'graph_expired_session_';

    public static function name(): string
    {
        return 'microsoft_graph';
    }

    private function getAccessToken(): string
    {

        $dateString = $this->em->getRepository(Email::class)->getDateExternalNewMessage($this->account);

        //@todo Model\Message[] n'existe plus
        die('-----' . $dateString);

        $expireSession = self::EXPIRE_SESSION . $this->account->getId();
        $tokenNameSession = self::TOKEN_NAME_SESSION . $this->account->getId();

        if (!$this->getSession()->get($expireSession)
            || ((new DateTime())->setTimestamp($this->getSession()->get($expireSession)) < new DateTime())
        ) {
            $this->mailReadLogger->info($this->prefixLog('graph_generate_access_token'));

            $formParams = [
                'client_id' => $this->account->getClientId(),
                'client_secret' => $this->account->getClientSecret(),
                'resource' => 'https://graph.microsoft.com/',
                'grant_type' => 'password',
                'username' => $this->account->getLogin(),
                'password' => $this->account->getPassword(),
            ];
            $url = 'https://login.microsoftonline.com/' . $this->account->getTenantId() . '/oauth2/token?api-version=1.0';
            $token = json_decode((new \GuzzleHttp\Client())->post($url, ['form_params' => $formParams])->getBody()->getContents());

            $dateStart = (new DateTime())->add(new DateInterval('PT1H'))->getTimestamp();

            $this->getSession()->set($expireSession, $dateStart);
            $this->getSession()->set($tokenNameSession, $token->access_token);

            $this->mailReadLogger->debug($this->prefixLog($tokenNameSession), [
                'access_token' => $this->getSession()->get($tokenNameSession)
            ]);
        }

        return $this->getSession()->get($tokenNameSession);
    }

    private function graph(): Graph
    {
        $graph = new Graph();
        $graph->setBaseUrl("https://graph.microsoft.com/")
            ->setAccessToken($this->getAccessToken())
            ->setApiVersion("v1.0");

        return $graph;
    }

    public function getMessages(): void
    {
        //exemple: 2016-03-07T16:55:39Z
        /** @var Email $emailDate */
        $emailDate = $this->em->getRepository(Email::class)->getDateExternalNewMessage($this->account);

        $dateString = null;
        if ($emailDate) {
            /** @var DateTime $dr */
            if ($dr = $emailDate->getDateReceived()) {
                $dr2 = $dr->add(new DateInterval('PT1S'));
                $dateString = $dr2->format('Y-m-d') . 'T' . $dr2->format('H:i:s') . 'Z';
            }
        }

        /** @var Model\Message[] $messages */
        $messagesPageSize = $this->graph()->createCollectionRequest('get', '/users/' . $this->account->getTenantId() . '/messages?'
            . '$expand=attachments'
            . ($dateString ? '&$filter=receivedDateTime gt ' . $dateString : null)
            . '&$orderby=receivedDateTime asc'
        )
            ->setReturnType(Model\Message::class)
            ->setPageSize(10);

        $messages = $messagesPageSize->getPage();

        $fs = new  Filesystem();

        foreach ($messages as $message) {
            $this->mailReadLogger->info($this->prefixLog('message'), ['subject' => $message->getSubject()]);

            $email = $this->em->getRepository(Email::class)->findOneBy(['externalId' => $message->getId()]);

            if (!$email) {
                $email = new Email();
                $this->em->persist($email);

                //$message->getSubject() . ['sender']['emailAddress']['address']

                $emailAddress = $message->getFrom()->getEmailAddress();

                if (strtolower($emailAddress->getAddress()) === strtolower($this->account->getAddress())) {
                    $email->setIsSent(true);
                    $email->setIsSend(true);
                }

                $email->setAccount($this->account)
                    ->setExternalId($message->getId())
                    ->setSubject($message->getSubject())
                    ->setHtmlBody($message->getBody()->getContent())
                    ->setFromAddress($emailAddress->getAddress())
                    ->setFromName($emailAddress->getName())
                    ->setToAddresses($message->getToRecipients())
                    ->setCcs($message->getCcRecipients())
                    ->setBccs($message->getBccRecipients())
                    ->setReplyTo($message->getReplyTo())
                    ->setDateSend($message->getSentDateTime())
                    ->setDateReceived($message->getReceivedDateTime());

                $emailOrigin = $this->em->getRepository(Email::class)->detectOrigin($email);
                $email->setEmailOrigin($emailOrigin);

                $this->em->flush();

                if ($message->getHasAttachments()) {
                    foreach ($message->getAttachments() as $attachment) {
                        $emailAttachment = $this->em->getRepository(EmailAttachment::class)->findOneBy([
                            'email' => $email,
                            'name' => $attachment['name']
                        ]);

                        if (!$emailAttachment) {
                            $emailAttachment = (new EmailAttachment())
                                ->setEmail($email)
                                ->setName($attachment['name']);

                            $this->em->persist($emailAttachment);
                            $this->em->flush();
                        }

                        $filename = $this->directory->getDirEmailFile($emailAttachment, true);

                        @$fs->dumpFile($filename, @base64_decode(@$attachment['contentBytes']));

                        $sfi = new SplFileInfo($filename, false, false);
                        $emailAttachment->setSize(@$sfi->getSize());
                        $emailAttachment->setExtension(@$sfi->getExtension());

                        $this->em->flush();

                        $this->mailReadLogger->info($this->prefixLog('addAttachment'), ['filename' => $filename]);
                    }
                }
            }
        }
    }

    public function deleteMessage($id)
    {
        $this->graph()->createRequest('delete', '/me/messages/' . $id);
    }
}

//    public function getMessages($mailbox)
//    {
//        $json = json_decode($this->graph->createRequest('get', '/users/' . $mailbox . '/mailFolders/Inbox/Messages'));
////        $messageList
//        foreach ($messageList->value as $mailItem) {
//            $attachments = (json_decode($this->sendGetRequest($this->baseURL . 'users/' . $mailbox . '/messages/' . $mailItem->id . '/attachments')))->value;
//            if (count($attachments) < 1) unset($attachments);
//            foreach ($attachments as $attachment) {
//                if ($attachment->{'@odata.type'} == '#microsoft.graph.referenceAttachment') {
//                    $attachment->contentBytes = base64_encode('This is a link to a SharePoint online file, not yet supported');
//                    $attachment->isInline = 0;
//                }
//            }
//            $messageArray[] = array('id' => $mailItem->id,
//                'sentDateTime' => $mailItem->sentDateTime,
//                'subject' => $mailItem->subject,
//                'bodyPreview' => $mailItem->bodyPreview,
//                'importance' => $mailItem->importance,
//                'conversationId' => $mailItem->conversationId,
//                'isRead' => $mailItem->isRead,
//                'body' => $mailItem->body,
//                'sender' => $mailItem->sender,
//                'toRecipients' => $mailItem->toRecipients,
//                'ccRecipients' => $mailItem->ccRecipients,
//                'toRecipientsBasic' => $this->basicAddress($mailItem->toRecipients),
//                'ccRecipientsBasic' => $this->basicAddress($mailItem->ccRecipients),
//                'replyTo' => $mailItem->replyTo,
//                'attachments' => $attachments);
//
//        }
//        return $messageArray;
//    }

