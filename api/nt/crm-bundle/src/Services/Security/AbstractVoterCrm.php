<?php

namespace Nicotec\CrmBundle\Services\Security;

use ApiPlatform\Doctrine\Orm\Paginator;
use Exception;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

abstract class AbstractVoterCrm extends Voter implements VoterCrmInterface
{
    abstract public function getVotersName(): array;

    public function __construct(protected Security        $security,
                                protected VoterAccess     $voterAccess,
                                protected KernelInterface $kernel)
    {
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        return $this->voteOnAttributeAuto($attribute, $subject, $token);
    }

    protected function voteOnAttributeAuto(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return $this->voterAccess->isGranted($attribute);
        }

        return false;
    }

    public function getNameVoterList(): ?string
    {
        return null;
    }

    /**
     * @param Paginator|mixed $subject
     * @throws Exception
     */
    protected function supports(string $attribute, mixed $subject): bool
    {
        $isInstance = false;

        if (Paginator::class) {
            if ($subject->count()) {
                $subject = $subject->getIterator()[0];
            }
        }

        if (is_array($this->getSupportsList())) {
            if (in_array(get_class($subject), $this->getSupportsList())) {
                $isInstance = true;
            }
        } elseif (is_a($subject, $this->getSupportsList())) {
            $isInstance = true;
        }

        if ($isInstance) {
            return in_array($attribute, $this->getVotersName());
        }

        return false;
    }

    public function getCategoryFilter(): string
    {
        return strtolower(trim($this->getCategory()));
    }
}
