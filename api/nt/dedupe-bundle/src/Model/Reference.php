<?php

namespace Nicotec\DedupeBundle\Model;

abstract class Reference
{
    protected string $id;
    /**
     * Préfixe du terme
     * sers pour l'indexation des termes
     */
    protected string $prefixTerm;
    protected string $term;
    protected string $idModel;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getPrefixTerm(): string
    {
        return $this->prefixTerm;
    }

    public function setPrefixTerm(string $prefixTerm): self
    {
        $this->prefixTerm = $prefixTerm;

        return $this;
    }

    public function getTerm(): string
    {
        return $this->term;
    }

    public function setTerm(string $term): self
    {
        $this->term = $term;

        return $this;
    }

    public function getIdModel(): string
    {
        return $this->idModel;
    }

    public function setIdModel(string $idModel): self
    {
        $this->idModel = $idModel;

        return $this;
    }
}
