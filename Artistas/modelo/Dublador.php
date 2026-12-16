<?php

require_once("Artista.php");

class Dublador extends Artista {

    //Atributos
    protected string $atuacao;

    //Métodos 
    public function getTipo() {
        return "D";
    }

    public function getDetalhe(){
        return $this->atuacao;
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