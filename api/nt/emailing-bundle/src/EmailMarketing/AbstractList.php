<?php

namespace Nicotec\EmailingBundle\EmailMarketing;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\EmailMarketing\List\InternalEmailMarketing;
use Nicotec\EmailingBundle\Entity\Bounce;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\External\NtEmailingBounce;
use Nicotec\EmailingBundle\Util\TraitDetect;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Crypto\DkimSigner;

/**
 * https://symfony.com/doc/5.0/components/mailer.html
 */
abstract class AbstractList implements ListInterface
{
    protected EntityManagerInterface $em;
    protected ?string $domainId;
    protected MailerInterface $mailerDefault;
    protected ?OutputInterface $output;

    public function setEntityManager(EntityManagerInterface $em): self
    {
        $this->em = $em;

        return $this;
    }

    public function getEntityManager(): EntityManagerInterface
    {
        return $this->em;
    }

    public function setDomain(Domain $domain): self
    {
        $this->domainId = $domain->getId();

        return $this;
    }

    public function getDomain(): ?Domain
    {
        if ($this->domainId) {
            return $this->em->getRepository(Domain::class)->find($this->domainId);
        }

        return null;
    }

    public function setMailerDefault(MailerInterface $mailerDefault): self
    {
        $this->mailerDefault = $mailerDefault;

        return $this;
    }

    public function getMailerDefault(): MailerInterface
    {
        return $this->mailerDefault;
    }

    public function getIsInternalActiveDkim(): bool
    {
        if (InternalEmailMarketing::SLUG === $this->getDomain()->getEmailMarketingName()) {
            if ($this->getDomain()->getIsInternalDkimValid()) {
                return true;
            }
        }

        return false;
    }

    public function getSigner(): ?DkimSigner
    {
        if ($this->getIsInternalActiveDkim()) {
            return new DkimSigner($this->getDomain()->getInternalDkimPrivate(),
                $this->getDomain()->getName(),
                $this->getDomain()->getInternalDkimName());
        }

        return null;
    }

    public function setOutput(?OutputInterface $output): self
    {
        $this->output = $output;

        return $this;
    }

    public function getOutput(): OutputInterface
    {
        return $this->output;
    }

    public function updateToBdd(): int
    {
        $a = $b = 0;
        $bounceRepository = $this->getEntityManager()->getRepository(Bounce::class);
        $bouncesUpdateTab = $bounceRepository->createQueryBuilder('a')
            ->select('a.id')
            ->where('a.isToUpdateBdd = 1')
            ->getQuery()
            ->execute();

        $classNtEmailingBounces = (new TraitDetect())->getClassNames($this->getEntityManager(), NtEmailingBounce::class);

        foreach ($bouncesUpdateTab as $bounceUpdateTab) {
            $bounceUpdate = $bounceRepository->find($bounceUpdateTab['id']);

            foreach ($classNtEmailingBounces as $entityClassName) {
                /** @var  $entity NtEmailingBounce */
                $entity = $this->getEntityManager()->getRepository($entityClassName)->findOneBy(['email' => $bounceUpdate->getEmail()]);

                if ($entity) {
                    $a++;
                    $b++;
                    $entity->setNtEmBounce($bounceUpdate);

                    $this->output?->writeln('<comment>Entity bounce: ' . $entityClassName . ' / '
                        . $entity->getId() . ' / ' . $entity->getEmail() . '</comment>');

                    $a++;
                }
            }

            $bounceUpdate->setIsToUpdateBdd(false);

//                    $this->output?->writeln('<info>Recipient: ' . $recipient->getId()
//                        . ' / ' . $recipient->getEmail()
//                        . ' / ' . $recipient->getDateSend()->format('Y-m-d H:i:s')
//                        . '>' . $dateBounceSub->format('Y-m-d H:i:s') . '</info>'
//                    );

            if ($a >= 100) {
                $this->getEntityManager()->flush();
                $this->getEntityManager()->clear();
                $a = 0;
            }
        }

        $this->getEntityManager()->flush();
        $this->getEntityManager()->clear();

        return $b;
    }
}
