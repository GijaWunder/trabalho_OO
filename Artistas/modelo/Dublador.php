<?php

require_once("Artista.php");

class Dublador extends Artista {

    //Atributos
    protected string $atuacao;

    //Métodos 
    public function getNomeA() {
        return $this->nome;
    }


    public function getTipo() {
        return "D";
    }

    /**
     * Get the value of atuacao
     */
    public function getAtuacao(): string
    {
        return $this->atuacao;
    }

    /**
     * Set the value of atuacao
     */
    public function setAtuacao(string $atuacao): self
    {
        $this->atuacao = $atuacao;

        return $this;
    }
}