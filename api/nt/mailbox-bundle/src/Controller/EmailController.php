<?php

namespace Nicotec\MailboxBundle\Controller;

use Nicotec\CrmBundle\Services\Search\Emails\SearchEmails;
use Nicotec\MailboxBundle\Repository\EmailRepository;
use Nicotec\MailboxBundle\Workbook\SendWorkbook;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntmb-emails', name: 'emails_')]
class EmailController extends AbstractController
{
    public function __construct(private EmailRepository $emailRepository)
    {
    }

    /**
     * Voir un email dans la file façon google
     */
    #[Route('/all/{emailId}', name: 'all', methods: ['GET'])]
    public function all(string $emailId): JsonResponse
    {
        return $this->json($this->emailRepository->getAll($emailId));
    }

    /**
     * Update email "non lu à partir d'ici"
     */
    #[Route('/nra/{emailId}', name: 'nra', methods: ['PATCH'])]
    public function nra(string $emailId): JsonResponse
    {
        $this->emailRepository->updateNra($emailId);

        return $this->json([]);
    }

    #[Route('/create/{accountId}', name: 'create', methods: ['POST'])]
    public function create(string $accountId): JsonResponse
    {
        return $this->json($this->emailRepository->create($accountId));
    }

    #[Route('/reply/{emailId}/all/{isReplyAll}', name: 'reply', methods: ['POST'])]
    public function reply(string $emailId, bool $isReplyAll): JsonResponse
    {
        return $this->json($this->emailRepository->createReply($emailId, $isReplyAll));
    }

    #[Route('/forward/{emailId}', name: 'forward', methods: ['POST'])]
    public function fwd(string $emailId): JsonResponse
    {
        return $this->json($this->emailRepository->createForward($emailId));
    }

    #[Route('/delete/{emailId}', name: 'delete', methods: ['DELETE'])]
    public function delete(string $emailId): JsonResponse
    {
        $this->emailRepository->delete($emailId);

        return $this->json([]);
    }

    #[Route('/send/{emailId}', name: 'send', methods: ['POST'])]
    public function send(string $emailId, SendWorkbook $sendWorkbook): JsonResponse
    {
        $sendWorkbook->send($emailId);

        return $this->json([]);
    }

    #[Route('/search/{text}', name: 'search', methods: ['GET'])]
    public function search(SearchEmails $searchEmails, string $text = ''): JsonResponse
    {
        $data = $this->emailRepository->searchEmails($text);

        $emailsAll = array_merge($data, $searchEmails->getResults($text));

        return $this->json($emailsAll);
    }
}
