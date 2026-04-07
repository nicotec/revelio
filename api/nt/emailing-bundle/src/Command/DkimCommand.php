<?php

namespace Nicotec\EmailingBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Domain;
use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Symfony\Component\HttpKernel\KernelInterface;

#[AsCommand(
    name: 'em:dkim:generate',
    description: 'generate dkim',
)]
class DkimCommand extends Command
{
    private string $rootDkim;
    private SymfonyStyle $io;

    public function __construct(private EntityManagerInterface $em,
                                KernelInterface                $kernel)
    {
        $this->rootDkim = $kernel->getProjectDir() . '/config/dkim';

        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $em = $this->em;

        $this->io = new SymfonyStyle($input, $output);
        $this->io->warning('attention: the command must be root');

        $helper = $this->getHelper('question');
        $question1 = new Question('Please enter the name of domain (site.com or xxx.site.com): ');
        $question1->setValidator(function ($answer) use ($em) {
            $answer = strtolower(trim($answer));

            $domain = $em->getRepository(Domain::class)->findOneBy([
                'name' => $answer,
            ]);

            if ($domain) {
                throw new RuntimeException(
                    'The name of the domain "' . $answer . '" exist'
                );
            }

            if (1 === preg_match("#^[a-z|\-]{3,50}\.[a-z]{2,8}$#", $answer, $matches)
                || 1 === preg_match("#^[a-z|\-]{3,50}\.[a-z|\-]{3,50}\.[a-z]{2,8}$#", $answer, $matches)) {
                if ($matches[0] === $answer) {
                    return $answer;
                }
            }

            throw new RuntimeException(
                'The name of the domain is incorrect'
            );
        });

        $domainName = $helper->ask($input, $output, $question1);

        $question2 = new Question('Please enter the domain DKIM (ex: xxx._domainkey): ');
        $question2->setValidator(function ($answer) {
            $answer = strtolower(trim($answer));

            if (strlen($answer) <= 3) {
                throw new RuntimeException(
                    'The domain of DKIM is not valid (xxx._domainkey format given) : "' . $answer . '"'
                );
            }

            return $answer;
        });

        $domainDkim = $helper->ask($input, $output, $question2);

        $question3 = new ConfirmationQuestion('Confirms the creation of the domain name "' . $domainName
            . '" with the DKIM "' . $domainDkim . '._domainkey" ? [y/n]: ', false, '/^(y|j)/i');

        if (!$helper->ask($input, $output, $question3)) {
            $this->io->error('dkim not generated');

            return 0;
        }

        $this->io->writeln('OK: ' . $domainName);

        $dir = $this->rootDkim . '/' . $domainName;

        $this->system('mkdir ' . $dir);
        $this->system('cd ' . $dir);

        //Générer la clef privé
        $this->system('openssl genrsa -out ' . $dir . '/dkim.private.key 4096');

        //Générer la clef public:
        $this->system('openssl rsa -in ' . $dir . '/dkim.private.key -out ' . $dir . '/dkim.public.key -pubout -outform PEM');

        $this->readFileByDomainName($this->rootDkim, $domainName, $domainDkim);

        $this->io->success('Dkim generated OK');

        return 1;
    }

    private function system($system): void
    {
        $this->io->writeln('<bg=black;fg=cyan>$ ' . $system . '</>');

        system($system);
    }

    private function readFileByDomainName($rootDkim, $domainName, $domainDkim): void
    {
        $domain = $this->em->getRepository(Domain::class)->findOneBy([
            'name' => $domainName,
        ]);

        if (!$domain) {
            $domain = new Domain();
            $domain->setName($domainName);
            $domain->setInternalDkimName($domainDkim);

            $this->em->persist($domain);
        }

        $finder = new Finder();
        $finder->in($rootDkim . '/' . $domainName);
        $finder->name('*.key');

        if ($finder->files()->count() > 0) {
            /** @var SplFileInfo $file */
            foreach ($finder->files() as $file) {
                $fileName = $file->getFilename();

                switch ($fileName) {
                    case 'dkim.public.key':
                        $domain->setInternalDkimPublic($file->getContents());

                        break;
                    case 'dkim.private.key':
                        $domain->setInternalDkimPrivate($file->getContents());

                        break;
                }
            }
        }

        $this->em->flush();
    }
}
