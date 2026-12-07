<?php

require_once("Dublador.php");

class Ator extends Dublador {

    //Atributos
    private int $oscar;

    //Métodos 
    public function getNomeA() {
        return $this->nome;
    }

    public function getTipo() {
        return "A";
    }

    /**
     * Get the value of oscar
     */
    public function getOscar(): int
    {
        return $this->oscar;
    }

    /**
     * Set the value of oscar
     */
    public function setOscar(int $oscar): self
    {
        $this->oscar = $oscar;

        return $this;
    }
}