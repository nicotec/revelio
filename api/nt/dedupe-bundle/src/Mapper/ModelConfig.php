<?php

namespace Nicotec\DedupeBundle\Mapper;

use Doctrine\Common\Collections\ArrayCollection;
use Nicotec\DedupeBundle\Component\OptionsResolver;

class ModelConfig
{
    private string $name;
    private string $trans;
    private string $class;
    private OptionsResolver $optionsResolver;
    private ProfileMapper $profileMapper;
    private AbstractDedupeType $configuration;
    private ArrayCollection $attributes;
    private ArrayCollection $fusions;
    private ArrayCollection $querys;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getTrans(): string
    {
        return $this->trans;
    }

    public function setTrans(string $trans): self
    {
        $this->trans = $trans;

        return $this;
    }

    public function getClass(): string
    {
        return $this->class;
    }

    public function setClass(string $class): self
    {
        $this->class = $class;

        return $this;
    }

    public function getOptionsResolver(): OptionsResolver
    {
        return $this->optionsResolver;
    }

    public function setOptionsResolver(OptionsResolver $optionsResolver): self
    {
        $this->optionsResolver = $optionsResolver;

        return $this;
    }

    public function getProfileMapper(): ProfileMapper
    {
        return $this->profileMapper;
    }

    public function setProfileMapper(ProfileMapper $profileMapper): self
    {
        $this->profileMapper = $profileMapper;

        return $this;
    }

    public function getConfiguration(): AbstractDedupeType
    {
        return $this->configuration;
    }

    public function setConfiguration(AbstractDedupeType $configuration): self
    {
        $this->configuration = $configuration;

        return $this;
    }

    public function getAttributes(): ArrayCollection
    {
        return $this->attributes;
    }

    public function setAttributes(ArrayCollection $attributes): self
    {
        $this->attributes = $attributes;

        return $this;
    }

    public function getFusions(): ArrayCollection
    {
        return $this->fusions;
    }

    public function setFusions(ArrayCollection $fusions): self
    {
        $this->fusions = $fusions;

        return $this;
    }

    public function getQuerys(): ArrayCollection
    {
        return $this->querys;
    }

    public function getQuerysList(): array
    {
        $list = [];
        foreach ($this->getQuerys() as $query) {
            $list[] = $query->getName();
        }

        return $list;
    }

    public function setQuerys(ArrayCollection $querys): self
    {
        $this->querys = $querys;

        return $this;
    }
}
