<?php

namespace Nicotec\EmailingBundle\Controller;

use Cron\CronBundle\Entity\CronJob;
use Doctrine\ORM\EntityManagerInterface;
use Nicotec\EmailingBundle\Entity\Config;
use Nicotec\EmailingBundle\Entity\Domain;
use Nicotec\EmailingBundle\Entity\UserGroup;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/ntem-config', name: 'config_')]
class ConfigController extends AbstractController
{
    public function __construct()
    {
    }

//    #[Route('/setup', name: 'config.setup')]
//    public function setup(EntityManagerInterface $em, string $cn): JsonResponse
//    {
//       $addCron = function($command, $schedule)use($em){
//           $cronJob = $em->getRepository(CronJob::class)->findOneBy(['name' => $command]);
//
//           if (!$cronJob) {
//               $cronJob = new CronJob();
//               $em->persist($cronJob);
//           }
//
//           $cronJob->setName($command);
//           $cronJob->setCommand($command.' --client=');
//           $cronJob->setSchedule($schedule);
//           $cronJob->setDescription($command);
//           $cronJob->setEnabled(true);
//
//           $em->flush();
//       };
//
//        $addCron('* * * * *', 'em:campaign:send');
//
//        $this->json([]);
//    }

    #[Route('/status', name: 'status')]
    public function status(EntityManagerInterface $em): JsonResponse
    {
        $domains = $em->getRepository(Domain::class)->findAll();
        $config = $em->getRepository(UserGroup::class)->findOneBy([]);

        $error = false;
        $domainsInfo = [];
        $configInfo = true;
        foreach ($domains as $domain) {
            if (!$domain->getIsInternalValid() && !$domain->getIsEmailMarketingValid() ) {
                $domainsInfo[] = $domain->getName();
                $error = true;
            }
        }

        if (!$config->getAddressFinishedCampaign()) {
            $configInfo = false;
            $error = true;
        }

        return $this->json([
            'error'       => $error,
            'domainsInfo' => $domainsInfo,
            'configInfo'  => $configInfo,
        ]);
    }
}
