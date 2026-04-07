<?php

namespace Nicotec\EmailingBundle\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Nicotec\EmailingBundle\Entity\CampaignLang;
use Nicotec\EmailingBundle\Services\Directory;
use Nicotec\EmailingBundle\Services\HtmlAnalyse\DomHtmlAnalyse;

/**
 * @todo à tester !
 */
class CampaignLangProcessor implements ProcessorInterface
{
    public function __construct(private ProcessorInterface $decorated,
                                private Directory          $directory,
                                private DomHtmlAnalyse     $domHtmlAnalyse,
    )
    {
    }

    /**
     * @param CampaignLang $data
     */
    public function process($data, Operation $operation, array $uriVariables = [], array $context = []): CampaignLang
    {
        $result = $this->decorated->process($data, $operation, $uriVariables, $context);


        $type = $context['collection_operation_name'];

        die($operation->getName());

        if (($type ?? null) === 'post') {
            $this->domHtmlAnalyse->ini($data);

        }

        if (($type ?? null) === 'delete') {
            $this->directory->delDirCampaignLang($data);
        }

        return $result;
    }
}
