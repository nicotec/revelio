<?php

namespace Nicotec\MailboxBundle\Repository;

use DateTime;
use Doctrine\ORM\QueryBuilder;
use Nicotec\MailboxBundle\Entity\Account;
use Nicotec\MailboxBundle\Entity\Email;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Nicotec\MailboxBundle\Entity\EmailAttachment;
use Nicotec\MailboxBundle\Entity\Signature;
use Nicotec\MailboxBundle\Event\MailboxSearchAddressEvent;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Mime\Email as EmailMime;
use Symfony\Component\Serializer\SerializerInterface;
use Twig\Environment;

class EmailRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry                  $registry,
                                private SerializerInterface      $serializer,
                                private Environment              $twig,
                                private RequestStack             $requestStack,
                                private EventDispatcherInterface $dispatcher,
                                private array                    $emailsList = [],
                                private int                      $nbEmailList = 0
    )
    {
        parent::__construct($registry, Email::class);
    }

    public function create($accountId): ?Email
    {
        if ($account = $this->_em->getRepository(Account::class)->find($accountId)) {
            $email = new Email();
            $email->setAccount($account);
            $email->setFromAddress($account->getAddress());
            $email->setFromName($account->getAddressName());
            $email->setHtmlBody($this->getSignature($account, $email));
            $email->setIsSent(true);

            $this->_em->persist($email);
            $this->_em->flush();

            return $email;
        }

        return null;
    }

    public function createByMessage(EmailMime $emailMime, bool $isReplyToAll = false): bool
    {
        if (isset($emailMime->getFrom()[0])) {
            if ($account = $this->_em->getRepository(Account::class)
                ->findOneBy(['address' => $emailMime->getFrom()[0]->getAddress()])) {
                $email = new Email();
                $email->setAccount($account);
                $email->setFromAddress($account->getAddress());
                $email->setFromName($account->getAddressName());
                if ($isReplyToAll) {
                    $email->setToAddresses($emailMime->getTo());
                } else {
                    $email->setToAddresses([$emailMime->getTo()[0]]);
                }
                $email->setHtmlBody($emailMime->getHtmlBody());
                $email->setTextBody($emailMime->getTextBody());
                $email->setIsSent(true);

                $this->_em->persist($email);
                $this->_em->flush();
            }

            return true;
        }

        return false;
    }

    public function createReply(string $emailOriginId, bool $isReplyToAll = false): ?Email
    {
        $exist = $this->findOneBy(['emailOrigin' => $emailOriginId,
            'isSent' => true,
            'isSend' => false,
            'isTrash' => false]);

        if ($exist) {
            return $exist;
        } else {
            if ($emailOrigin = $this->find($emailOriginId)) {
                $emailText = $emailOrigin->getHtmlBody() ?? $emailOrigin->getTextBody();
                $account = $emailOrigin->getAccount();

                $htmlFinalHistory = $this->twig->render('@NicotecMailbox/email/reply.html.twig', [
                    'locale' => $this->requestStack->getCurrentRequest()->getLocale(),
                    'form_address' => $emailOrigin->getFromAddress()[0],
                    'submit_date' => $emailOrigin->getDateReceived(),
                    'email_historical' => $emailText,
                ]);

                $email = new Email();
                $email->setAccount($account);
                $email->setEmailOrigin($emailOrigin);
                $email->setFromAddress($account->getAddress());

                if (strlen($formAddressName = trim($account->getLastname() . ' ' . $account->getFirstname())) > 0) {
                    $email->setFromName($formAddressName);
                }

                $toAddresses = [
                    [
                        'address' => $emailOrigin->getFromAddress(),
                        'name' => $emailOrigin->getFromName()
                    ]
                ];

                if ($isReplyToAll) {
                    $email->setIsReplyAll(true);

                    foreach ($emailOrigin->getCcs() as $cc) {
                        $toAddresses[] = [
                            'address' => $cc['address'],
                            'name' => $cc['name'] ?? null
                        ];
                    }
                }

                $email->setToAddresses($toAddresses);
                $email->setSubject('Re: ' . $emailOrigin->getSubject());
                $email->setLanguage($emailOrigin->getLanguage());
                $email->setHtmlBody($this->getSignature($account, $emailOrigin) . '<hr>' . $htmlFinalHistory);
                $email->setIsSent(true);

                $this->_em->persist($email);
                $this->_em->flush();

                return $email;
            }
        }

        return null;
    }

    public function createForward(string $emailOriginId): ?Email
    {
        if ($emailOrigin = $this->find($emailOriginId)) {
            $locale = $this->requestStack->getCurrentRequest()->getLocale();
            $account = $emailOrigin->getAccount();

            $email = new Email();
            $email->setAccount($account);
            $email->setEmailOrigin($emailOrigin);
            $email->setFromAddress($account->getAddress());
            $email->setSubject('Fwd: ' . $emailOrigin->getSubject());
            $email->setLanguage($emailOrigin->getLanguage());
            $email->setHtmlBody($this->getSignature($account, $emailOrigin) . $this->historical($emailOrigin, $locale));
            $email->setIsSent(true);
            $email->setIsForward(true);

            $this->_em->persist($email);
            $this->_em->flush();

            return $email;
        }

        return null;
    }

    public function delete(string $id): void
    {
        if ($email = $this->find($id)) {
            foreach ($email->getEmailAttachments() as $attachment) {
                $email->removeEmailAttachment($attachment);

                $this->_em->getRepository(EmailAttachment::class)->removeFile($attachment);
            }

            //@todo delete file

            $this->_em->remove($email);
            $this->_em->flush();

            $this->_em->clear(Email::class);
            $this->_em->clear(EmailAttachment::class);
        }
    }

    public function updateNra(string $emailId): void
    {
        if ($emailFirst = $this->find($emailId)) {
            $emailFirst->setIsRead(false);
            $emailFirst->setDateRead(null);

            $this->emailsOrigin($emailFirst);

            /** @var Email $emailOrigin */
            foreach ($this->emailsList as $emailOrigin) {
                $emailOrigin->setIsRead(false);
                $emailOrigin->setDateRead(null);
            }

            $this->_em->flush();
        }
    }

    /**
     * @return Email[]
     */
    public function getAll(string $emailId): array
    {
        $emailsSearch = [];
        $emailFirst = $this->find($emailId);

        if ($emailFirst) {
            if (!$emailFirst->getIsRead()) {
                $emailFirst->setIsRead(true);
                $emailFirst->setDateRead(new DateTime());
            }

            $nbStart = 100;

            $this->nbEmailList = $nbStart;
            $this->emailsOrigin($emailFirst);
            $this->nbEmailList = $nbStart;
            $this->emailsNext($emailFirst);

            $emailsSearch[$nbStart] = $this->serializer->normalize($emailFirst, null,
                ['groups' => 'email:view']);

            /** @var Email $emailSearchEmail */
            foreach ($this->emailsList as $emailSearch) {
                $emailSearchEmail = $emailSearch['email'];

                $emailsSearch[$emailSearch['id']] =
                    $this->serializer->normalize($emailSearchEmail, null,
                        ['groups' => 'email:view']);

                if (!$emailSearchEmail->getIsRead()) {
                    $emailSearchEmail->setIsRead(true);
                    $emailSearchEmail->setDateRead(new DateTime());
                }
            }

            $this->_em->flush();

            krsort($emailsSearch);
        }

////        $body = false;
//        $start = false;
//        $end = false;
//        foreach ($emailsSearch as $emailSearch) {
//            $origin = $emailSearch->getTextHtml() ? $emailSearch->getTextHtml() : $emailSearch->getTextPlain();
//            $mh = new MinifyHTML($origin, ['xhtml', 'cssMinifier', 'jsMinifier', 'jsCleanComments']);
//            $originMini = $mh->process();
////            $emailSearch->setTextHtml(trim(strip_tags($originMini)));
////            $emailSearch->setTextHtml(str_replace(["<br />", "\n", "\r", "\n\r"], '', trim(strip_tags(nl2br($origin)))));
////            $emailSearch->setTextHtml(trim(nl2br($origin)));
//
////            if ($start) {
////                $result = preg_replace('#' . $start . '.*' . $end . '#m', '', $originMini);
////                $emailSearch->setTextHtml($result);
////            }
//
//            $start = substr($originMini, 0, 30);
//            $end = substr($originMini, -30);
////            $body = $origin;
//        }

        /** @var Email[] $emailsSearch */
        return array_values($emailsSearch);
    }

    private function emailsOrigin(Email $email, bool $recursive = true): void
    {
        if (count($this->emailsList) <= 100) {
            if ($emailOrigin = $email->getEmailOrigin()) {
                if (!isset($this->emailsList[str_replace('-', '', ($emailOrigin->getId()))])) {
                    $this->emailsList[str_replace('-', '', $emailOrigin->getId())]
                        = ['id' => ++$this->nbEmailList, 'email' => $emailOrigin];

                    $recursive ? $this->emailsOrigin($emailOrigin, $recursive) : null;
                    $recursive ? $this->emailsNext($emailOrigin, $recursive) : null;
                }
            }
        }
//        /** @var Email[] $emails */
//        return $emails;
    }

    private function emailsNext(Email $email, bool $recursive = true): void
    {
        if (count($this->emailsList) <= 100) {
            /** @var Email[] $emailsNext */
            $emailsNext = $this->findBy(['emailOrigin' => $email]);

//            echo 'count: ' . count($emailsNext);
            foreach ($emailsNext as $index => $emailNext) {
                if (!isset($this->emailsList[str_replace('-', '', $emailNext->getId())])) {
                    $this->emailsList[str_replace('-', '', $emailNext->getId())]
                        = ['id' => --$this->nbEmailList, 'email' => $emailNext];
//                    echo '//emailsNext: ' . $emailNext->getId();

                    $recursive ? $this->emailsOrigin($emailNext, $recursive) : null;
                    $recursive ? $this->emailsNext($emailNext, $recursive) : null;
                }
            }
        }

//        /** @var Email[] $emails */
//        return $emails;
    }

    public function searchEmails(string $text): array
    {
        $emails = [];
        $expr = $this->_em->getExpressionBuilder();

        //Account
        /** @var Account[] $accounts */
        $accounts = $this->_em->getRepository(Account::class)->createQueryBuilder('a')
            ->andWhere($expr->like('a.address', $expr->literal('%_@__%.__%')))
            ->andWhere($expr->like('a.address', $expr->literal('%' . $text . '%')))
            ->distinct()
            ->getQuery()
            ->execute();

        if ($accounts) {
            $emailsOption = [];

            foreach ($accounts as $account) {
                $emailsOption[] = [
                    'label' => $account->getAddress() . ($account->getAddressName() ? ' (' . $account->getAddressName() . ')' : null),
                    'value' => $account->getAddress() . ($account->getAddressName() ? '|' . $account->getAddressName() : null)
                ];
            }

            $emails[] = [
                'label' => 'Account',
                'options' => $emailsOption,
            ];
        }

        //Inbox
        $resultsFrom = $this->createQueryBuilder('a')
            ->select('DISTINCT a.fromAddress, a.fromName')
            ->andWhere($expr->like('a.fromAddress', $expr->literal('%_@__%.__%')))
            ->andWhere($expr->like('a.fromAddress', $expr->literal('%' . $text . '%')))
            ->setMaxResults(10)
//            ->distinct()
            ->getQuery()
            ->execute();

        if ($resultsFrom) {
            $emailsOption = [];

            foreach ($resultsFrom as $resultFrom) {
                $emailsOption[] = [
                    'label' => $resultFrom['fromAddress'] . ($resultFrom['fromName'] ? ' (' . $resultFrom['fromName'] . ')' : null),
                    'value' => $resultFrom['fromAddress'] . ($resultFrom['fromName'] ? '|' . $resultFrom['fromName'] : null)
                ];
            }

            $emails[] = [
                'label' => 'Email',
                'options' => $emailsOption,
            ];
        }

//        $resultTo = $this->createQueryBuilder('a')
//            ->andWhere($expr->like('a.toAddress', $expr->literal('%' . $text . '%')))
//            ->select('a.toAddress')
//            ->getQuery()
//            ->execute();
//
//        foreach ($resultTo as $emailLabel) {
//            $emailLabel = $emailLabel['toAddress'][0];
//
//            if (!isset($emailsExist[$emailLabel])) {
//                $emails[0]['label'] = 'Inbox';
//                $emails[0]['options'][] = [
//                    'label' => $emailLabel,
//                    'value' => $emailLabel
//                ];
//
//                $emailsExist[$emailLabel] = true;
//            }
//        }

//        /** @var MailboxSearchAddressEvent $searchEvent */
//        $searchEvent = $this->dispatcher->dispatch(new MailboxSearchAddressEvent($this->_em, $text), MailboxSearchAddressEvent::NAME);
//        $result = $msae->getResults();

//        return array_merge($emails, $searchEvent->getResults());
        return $emails;
    }

    public function detectOrigin(Email $email): ?Email
    {
        if (false === $email->getIsSent()) {
            $isValid = false;
            $termOk = '';
            $terms = [
                're : ',
                're: ',
                're:',
                're :',
            ];

            foreach ($terms as $term) {
                if (stristr(substr($email->getSubject(), 0, strlen($term)), $term) !== false) {
                    $isValid = true;
                    $termOk = $term;

                    break;
                }
            }

            if ($isValid) {
                $subject = substr($email->getSubject(), strlen($termOk));

                return $this->createQueryBuilder('a')
                    ->andWhere('a.id != :id')
                    ->andWhere('a.account = :account')
                    ->andWhere('a.subject = :subject')
                    ->andWhere('a.isSent = :isSent')
                    ->andWhere('a.toAddress LIKE :toAddress')
                    ->setParameters([
                        'id' => $email->getId(),
                        'account' => $email->getAccount(),
                        'subject' => $subject,
                        'isSent' => true,
                        'toAddress' => '%' . $email->getFromAddress()[0] . '%',
                    ])
                    ->orderBy('a.created', 'desc')
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();
            }
        }

        return null;
    }

    public function cleanSpam(Account $account): void
    {
        /** @var Email[] $emails */
        $emails = $this->createQueryBuilder('a')
            ->andWhere('a.account = :account')
            ->andWhere('a.isSpam = :isSpam')
            ->andWhere('a.created < :created')
            ->setParameters([
                'account' => $account,
                'created' => new DateTime('-30 days'),
                'isSpam' => true,
            ])
            ->orderBy('a.created', 'desc')
            ->setMaxResults(200)
            ->getQuery()
            ->execute();

        foreach ($emails as $email) {
            foreach ($email->getEmailAttachments() as $attachment) {
                $email->removeEmailAttachment($attachment);

                $this->_em->getRepository(EmailAttachment::class)->removeFile($attachment);
            }

            $this->_em->remove($email);
        }

        $this->_em->flush();
    }


    private function getSignature(Account $account, ?Email $email = null): ?string
    {
        $signature = null;

        if ($email) {
            if ($email->getLanguage()) {
                $signature = $this->_em->getRepository(Signature::class)->findOneBy([
                    'account' => $account,
                    'language' => $email->getLanguage(),
                ]);
            }
        }

        if (!$signature) {
            $signature = $this->_em->getRepository(Signature::class)->findOneBy([
                'account' => $account,
            ]);
        }

        if ($signature) {
            if ($signature->getContent()) {
                return '<br><br>' . $signature->getContent();
            }
        }

        return null;
    }

    private function historical(Email $email, string $locale = '', string $content = '', int $a = 0): ?string
    {
        $implode = function (array $addresses) {
            return implode(', ', $addresses);
        };

        if ($emailOrigin = $email->getEmailOrigin()) {
            $emailText = $email->getHtmlBody() ? $email->getHtmlBody() : $email->getTextBody();

            $content .= $this->twig->render('@NicotecMailbox/email/forward.html.twig', [
                'locale' => $locale,
                'a' => $a,
                'form_address' => $implode($emailOrigin->getFromAddress()),
                'to_address' => $implode($emailOrigin->getToAddress()),
                'subject' => $emailOrigin->getSubject(),
                'submit_date' => $emailOrigin->getDateReceived(),
                'email_historical' => $emailText,
            ]);

            if ($emailOrigin->getEmailOrigin()) {
                $a++;
                $this->historical($emailOrigin, $locale, $content, $a);
            }
        }

        return $content;
    }

    public function addQueryByTypeBox(QueryBuilder $qb, string $typeBox): void
    {
        $alias = $qb->getAllAliases()['0'];

        match ($typeBox) {
            'inbox' => $qb->andWhere($alias . '.isSent = 0 AND ' . $alias . '.isTrash = 0 AND ' . $alias . '.isSpam = 0')->orderBy($alias . '.dateReceived', 'desc'),
            'notRead' => $qb->andWhere($alias . '.isRead = 0 AND ' . $alias . '.isSent = 0 AND ' . $alias . '.isTrash = 0 AND ' . $alias . '.isSpam = 0')->orderBy($alias . '.dateReceived', 'desc'),
            'important' => $qb->andWhere($alias . '.isImportant = 1')->orderBy($alias . '.created', 'desc'),
            'favorite' => $qb->andWhere($alias . '.isFavorite = 1')->orderBy($alias . '.created', 'desc'),
            'sent' => $qb->andWhere($alias . '.isSent = 1 AND '.$alias . '.isSend = 1')->orderBy($alias . '.dateSend', 'desc'),
            'snoozed' => $qb->andWhere($alias . '.isSent = 1 AND '.$alias . '.isSend = 1 AND '.$alias . '.isSnoozed = 1')->orderBy($alias . '.dateSend', 'desc'),
            'draft' => $qb->andWhere($alias . '.isSent = 1 AND '.$alias . '.isSend = 0 AND '.$alias . '.isSnoozed = 0')->orderBy($alias . '.created', 'desc'),
            'archive' => $qb->andWhere($alias . '.isArchive = 1')->orderBy($alias . '.dateReceived', 'desc'),
            'trash' => $qb->andWhere($alias . '.isTrash = 1')->orderBy($alias . '.updated', 'desc'),
            'spam' => $qb->andWhere($alias . '.isSpam = 1')->orderBy($alias . '.updated', 'desc'),
            'search' => $qb->orderBy($alias . '.updated', 'desc'), //@todo à finir
            default => 'unknown status code',
        };
    }

    /**
     * @deprecated use addQueryByTypeBox
     * @todo sent -> answered //KO !!! | sendWaiting -> Snoozed | basket -> Trash //ok
     */
    static public function queryBoxParams(?string $key = null): array
    {
        $configs = [
            'inbox' => ['isSent' => 0, 'isTrash' => 0, 'isSpam' => 0],
            'notRead' => ['isRead' => 0, 'isSent' => 0, 'isTrash' => 0, 'isSpam' => 0],
            'important' => ['isImportant' => 1],
            'favorite' => ['isFavorite' => 1],
            'sent' => ['isSent' => 1, 'isSend' => 1],
            'snoozed' => ['isSent' => 1, 'isSend' => 0, 'isSnoozed' => 1],
            'draft' => ['isSent' => 1, 'isSend' => 0, 'isSnoozed' => 0],
            'archive' => ['isArchive' => 1],
            'trash' => ['isTrash' => 1],
            'spam' => ['isSpam' => 1],
        ];

        if ($key) {
            return $configs[$key];
        }

        return $configs;
    }

    public function counters(?Account $account): array
    {
        $query = function (array $params) use ($account) {
            if ($account) {
                $params['account'] = $account;
            }

            return $this->count($params);
        };

        $cc = [];
        foreach (array_keys(self::queryBoxParams()) as $key) {
            $cc[$key] = $query(self::queryBoxParams($key));
        }

        return $cc;
    }

    /**
     * @deprecated use addQueryByTypeBox
     */
    public function byTypeDocFilter(QueryBuilder $queryBuilder, string $key)
    {
        foreach (self::queryBoxParams($key) as $property => $value) {
            $queryBuilder->andWhere('o.' . $property . ' = ' . $value);
        }
    }

    /**
     * MicrosoftGraphApi
     * New Message
     * 2016-03-07T16:55:39Z
     */
    public function getDateExternalNewMessage(Account $account): ?string
    {
        /** @var Email $email */
        $email = $this->createQueryBuilder('a')
            ->andWhere('a.account = :account')
            ->andWhere('a.dateReceived IS NOT NULL')
            ->setParameters([
                'account' => $account
            ])
            ->orderBy('a.dateReceived', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($email) {
            return $email->getDateReceived();
        }

        return null;
    }
}
