<?php

abstract class Artista {

    //Atributos
    protected int $id;
    protected string $nome;
    protected int $anosCarreira;

    //Métodos
    public abstract function getNomeA();
    public abstract function getTipo();

    public function __toString() {
        $dados = sprintf("%d|%s|%s|%d|%s", 
                    $this->id, $this->getTipo(), $this->nome, 
                    $this->anosCarreira, $this->getNomeA());
        return $dados;
    }


    /**
     * Get the value of id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nome
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of anosCarreira
     */
    public function getAnosCarreira(): string
    {
        return $this->anosCarreira;
    }

    /**
     * Set the value of anosCarreira
     */
    public function setAnosCarreira(string $anosCarreira): self
    {
        $this->anosCarreira = $anosCarreira;

        return $this;
    }
}