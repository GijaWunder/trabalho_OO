<?php

require_once("Artista.php");

class Cantor extends Artista {

    //Atributos
    protected string $generoMusical;
    //protected ?int $album = null;

    //Métodos 
    public function getTipo() {
        return "C";
    }

    public function getDetalhe(){
        return $this->generoMusical;
    } 

    /**
     * Get the value of generoMusical
     */
    public function getGeneroMusical(): string
    {
        return $this->generoMusical;
    }

    /**
     * Set the value of generoMusical
     */
    public function setGeneroMusical(string $generoMusical): self
    {
        $this->generoMusical = $generoMusical;

        return $this;
    }

    /**
     * Get the value of album
     */
    /*public function getAlbum(): int
    {
        return $this->album;
    }

    /**
     * Set the value of album
     */
   /* public function setAlbum(int $album): self
    {
        $this->album = $album;

        return $this;
    }*/
}