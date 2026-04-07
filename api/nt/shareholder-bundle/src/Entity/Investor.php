<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Metadata\ApiResource;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Entity\Method as MT;
use Nicotec\ShareholderBundle\Entity\Group\PersonGroup;

#[ApiResource(
    shortName: 'ntshInvestor',
//    normalizationContext: ['jsonld_embed_context' => true],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ORM\Table(name: 'ntsh_investor')]
#[ORM\Entity]
#[ORM\Index(fields: ['id'])]
#[ORM\Index(fields: ['firstname'])]
#[ORM\Index(fields: ['lastname'])]
#[ORM\Index(fields: ['email'])]
#[ORM\Index(fields: ['addressStreet'])]
#[ORM\Index(fields: ['addressPlace'])]
#[ORM\Index(fields: ['addressFloorDoor'])]
#[ORM\Index(fields: ['addressBuilding'])]
#[ORM\Index(fields: ['addressCity'])]
#[ORM\Index(fields: ['addressZipcode'])]
#[ORM\Index(fields: ['comment'])]
#[ORM\HasLifecycleCallbacks]
class Investor
{
    use MT\Uuid;
    use PersonGroup;
    use MT\SocialNetworkLink\SocialNetworkLink;
    use MT\CreatedUpdated;

    #[ORM\Column(type: Types::BOOLEAN)]
    protected bool $isEnterprise = false;

    #[ORM\ManyToOne(targetEntity: 'InvestorSociety')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?InvestorSociety $investorSociety = null;

    public function getIsEnterprise(): int
    {
        return $this->isEnterprise;
    }

    public function setIsEnterprise(int $isEnterprise): void
    {
        $this->isEnterprise = $isEnterprise;
    }

    public function getInvestorSociety(): ?InvestorSociety
    {
        return $this->investorSociety;
    }

    public function setInvestorSociety(?InvestorSociety $investorSociety): self
    {
        $this->investorSociety = $investorSociety;

        return $this;
    }
}
