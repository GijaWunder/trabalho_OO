<?php

abstract class Artista {

    //Atributos
    protected int $id;
    protected string $nome;
    protected int $anosCarreira;
    protected string $nacionalidade;

    //Métodos
    public abstract function getTipo();
    public abstract function getDetalhe();

    public function __toString() {
        $dados = sprintf("ID: %d | Tipo: %s | Nome: %s | Anos de carreira: %d | Nacionalidade: %s | Detalhe: %s", 
                    $this->id, $this->getTipo(), $this->nome, 
                    $this->anosCarreira, $this->nacionalidade, $this->getDetalhe());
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
    public function getAnosCarreira(): int
    {
        return $this->anosCarreira;
    }

    /**
     * Set the value of anosCarreira
     */
    public function setAnosCarreira(int $anosCarreira): self
    {
        $this->anosCarreira = $anosCarreira;

        return $this;
    }

    /**
     * Get the value of nacionalidade
     */
    public function getNacionalidade(): string
    {
        return $this->nacionalidade;
    }

    /**
     * Set the value of nacionalidade
     */
    public function setNacionalidade(string $nacionalidade): self
    {
        $this->nacionalidade = $nacionalidade;

        return $this;
    }
}