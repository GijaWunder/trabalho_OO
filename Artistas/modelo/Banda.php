<?php

require_once("Cantor.php");

class Banda extends Cantor {

    //Atributos
    private string $integrantes;

    //Métodos 
    public function getNomeA() {
        return $this->nome;
    }

    public function getTipo() {
        return "B";
    }

    /**
     * Get the value of integrantes
     */
    public function getIntegrantes(): string
    {
        return $this->integrantes;
    }

    /**
     * Set the value of integrantes
     */
    public function setIntegrantes(string $integrantes): self
    {
        $this->integrantes = $integrantes;

        return $this;
    }
}