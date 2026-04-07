<?php

namespace Nicotec\ShareholderBundle\Entity;

use ApiPlatform\Doctrine\Orm\Filter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Nicotec\CrmBundle\Doctrine\Filter\SearchLineFilter;
use Nicotec\CrmBundle\Entity\Method as MT;
use Nicotec\ShareholderBundle\Entity\Group\PersonGroup;
use Nicotec\ShareholderBundle\Entity\Method\ActionShareholder;
use Nicotec\ShareholderBundle\Repository\ShareholderRepository;

#[ApiResource(
    shortName: 'ntshShareholder',
//    normalizationContext: ['jsonld_embed_context' => true],
    paginationItemsPerPage: 10,
    paginationMaximumItemsPerPage: 100,
)]
#[ApiFilter(PropertyFilter::class)]
#[ApiFilter(SearchLineFilter::class)]
#[ORM\Table(name: 'ntsh_shareholder')]
#[ORM\Entity(repositoryClass: ShareholderRepository::class)]
#[ORM\Index(fields: ['idOld'])]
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
class Shareholder
{
    const TO_STRING_FIELD = 'id';

    use MT\Uuid;
    use PersonGroup;
    use MT\PersonShareholder;
    use MT\SocialNetworkLink\SocialNetworkLink;
    use ActionShareholder;
    use MT\IsEmployee;
    use MT\IsDeceased;
    use MT\CreatedUpdated;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\DateFilter::class)]
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    protected ?DateTimeInterface $yearOfBirth = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\ManyToOne(targetEntity: 'ShareholderOrigin')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?ShareholderOrigin $shareholderOrigin = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\ManyToOne(targetEntity: 'ShareholderCondition')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?ShareholderCondition $shareholderCondition = null;

    #[ApiFilter(Filter\OrderFilter::class)]
    #[ApiFilter(Filter\SearchFilter::class)]
    #[ORM\ManyToOne(targetEntity: 'ShareholderLegal')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    protected ?ShareholderLegal $shareholderLegal = null;

    public function getYearOfBirth(): ?DateTimeInterface
    {
        return $this->yearOfBirth;
    }

    public function setYearOfBirth(?DateTimeInterface $yearOfBirth): self
    {
        $this->yearOfBirth = $yearOfBirth;

        return $this;
    }

    public function getShareholderOrigin(): ?ShareholderOrigin
    {
        return $this->shareholderOrigin;
    }

    public function setShareholderOrigin(?ShareholderOrigin $shareholderOrigin): self
    {
        $this->shareholderOrigin = $shareholderOrigin;

        return $this;
    }

    public function getShareholderCondition(): ?ShareholderCondition
    {
        return $this->shareholderCondition;
    }

    public function setShareholderCondition(?ShareholderCondition $shareholderCondition): self
    {
        $this->shareholderCondition = $shareholderCondition;

        return $this;
    }

    public function getShareholderLegal(): ?ShareholderLegal
    {
        return $this->shareholderLegal;
    }

    public function setShareholderLegal(?ShareholderLegal $shareholderLegal): self
    {
        $this->shareholderLegal = $shareholderLegal;

        return $this;
    }
}
