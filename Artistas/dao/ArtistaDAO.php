<?php

require_once("modelo/Dublador.php");
require_once("modelo/Ator.php");
require_once("modelo/Cantor.php");
require_once("modelo/Banda.php");
require_once("utilidade/Conexao.php");

class ArtistaDAO {

    public function inserir(Artista $artista) {
        //Persisti o objeto $artista no banco de dados
        $sql = "INSERT INTO artistas
                    (tipo, nome, anosCarreira, generoMusical, /*album, integrantes,*/ atuacao, oscar, nacionalidade)
                VALUES (?, ?, ?, ?, ?, ?/*, ?*/, ?)";
        
        //inserindo o artista
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if($artista instanceof Dublador) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNome(),
                $artista->getAnosCarreira(),
                //null,
                null,
                $artista->getAtuacao(),
                null,
                $artista->getNacionalidade()

            ));
        
        } else if($artista instanceof Ator) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNome(),
                $artista->getAnosCarreira(),
               // null,
                null,
                $artista->getAtuacao(),
                $artista->getOscar(),
                $artista->getNacionalidade()

            ));

        } else if($artista instanceof Cantor) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNome(),
                $artista->getAnosCarreira(),
                $artista->getGeneroMusical(),
               // $artista->getAlbum(),
               // null,
                null,
                null,
                $artista->getNacionalidade()

            ));

        } /*else if($artista instanceof Banda) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNome(),
                $artista->getAnosCarreira(),
                $artista->getGeneroMusical(),
                $artista->getAlbum(),
                $artista->getIntegrantes(),
                null,
                null
            ));
        }*/
            
    }

    //lista os artistas usando o select no banco de dados, retorna os artistas e escreve com o __toString do Artista
    public function listar() {
        $sql = "SELECT * FROM artistas";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $artistas = $this->mapear($dados);
        return $artistas;
    }

    //recebe um id e procura no banco de dados
    public function buscarPorId($idArtista) {
        $sql = "SELECT * FROM artistas WHERE id = " . $idArtista;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        //NULL (se não encontrar um artista)
        if(count($dados) == 0)
            return null;

        //artista encontrado
        $artistas = $this->mapear($dados);
        return $artistas[0];
    }

    //faz um delete no banco de dados com o id recebido
    public function excluir($id) {
        $sql = "DELETE FROM artistas WHERE id = " . $id;
        $conn = Conexao::getConexao();

        $stm = $conn->prepare($sql);
        $stm->execute();
    }

    //transforma os dados do banco de dados em objetos php
    private function mapear(array $dados): array {
        $artistas = array();
        
        foreach($dados as $d) {
            $tipo = $d['tipo']; 
            
            $artista = null;
            //vai criar dublador, os atributos de cantor e ator vao ficar de fora
            if($tipo == "D") {
                $artista = new Dublador();
                $artista->setAtuacao($d["atuacao"]);

            } else if($tipo == "A") {
                $artista = new Ator();
                $artista->setAtuacao($d["atuacao"]);
                $artista->setOscar($d["oscar"]);

            } else if($tipo == "C") {
                $artista = new Cantor();
                $artista->setGeneroMusical($d["generoMusical"]);
               // $artista->setAlbum($d["album"]);

            } /*else if($tipo == "B") {
                $artista = new Banda();
                $artista->setGeneroMusical($d["generoMusical"]);
                $artista->setAlbum($d["album"]);
                $artista->setIntegrantes($d["integrantes"]);

            }*/ else
                continue;

            //sao os atributos em comum
            $artista->setId($d["id"]);
            $artista->setNome($d["nome"]);
            $artista->setAnosCarreira($d["anosCarreira"]);
            $artista->setNacionalidade($d["nacionalidade"]);

            array_push($artistas, $artista);
        }

        return $artistas;        
    }


}