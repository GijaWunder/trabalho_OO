<?php

require_once("modelo/Artista.php");
require_once("modelo/Dublador.php");
require_once("modelo/Ator.php");
require_once("modelo/Cantor.php");
require_once("modelo/Banda.php");
require_once("utilidade/Conexao.php");

class ArtistaDAO {

    public function inserir(Artista $artista) {
        $sql = "INSERT INTO artistas
                    (tipo, nomeA, anosCarreira, atuacao, oscar, generoMusical, album, integrantes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if($artista instanceof Dublador) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNomeA(),
                $artista->getAnosCarreira(),
                $artista->getAtuacao(),
                null,
                null,
                null,
                null
            ));
        
        } else if($artista instanceof Ator) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNomeA(),
                $artista->getAnosCarreira(),
                $artista->getAtuacao(),
                $artista->getOscar(),
                null,
                null,
                null
            ));
        
        } else if($artista instanceof Cantor) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNomeA(),
                $artista->getAnosCarreira(),
                null,
                null,
                $artista->getGeneroMusical(),
                $artista->getAlbum(),
                null
            ));
        
        }else if($artista instanceof Banda) {
            $stm->execute(array(
                $artista->getTipo(),
                $artista->getNomeA(),
                $artista->getAnosCarreira(),
                null,
                null,
                $artista->getGeneroMusical(),
                $artista->getAlbum(),
                $artista->getIntegrantes(),
            ));
        
        }
            
    }

    public function listar() {
        $sql = "SELECT * FROM artistas";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $artistas = $this->mapear($dados);
        return $artistas;
    }

    public function buscarPorId($idArtista) {
        $sql = "SELECT * FROM artistas WHERE id = " . $idArtista;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        //NULL (caso não encontre um cliente)
        if(count($dados) == 0)
            return null;

        //Objeto do cliente encontrado
        $artistas = $this->mapear($dados);
        return $artistas[0];
    }

    public function excluir($id) {
        $sql = "DELETE FROM artistas WHERE id = " . $id;
        $conn = Conexao::getConexao();

        $stm = $conn->prepare($sql);
        $stm->execute();
    }

    private function mapear(array $dados): array {
        $artistas = array();
    
        foreach($dados as $d) {
            $tipo = $d['tipo'];
            
            $artista = null;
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
                $artista->setAlbum($d["album"]);

            }else if($tipo == "B") {
                $artista = new Banda();
                $artista->setGeneroMusical($d["generoMusical"]);
                $artista->setAlbum($d["album"]);
                $artista->setIntegrantes($d["integrantes"]);

            }else
                continue;

            $artista->setId($d["id"]);
            $artista->setNome($d["nome"]);
            $artista->setAnosCarreira($d["anosCarreira"]);

            array_push($artistas, $artista);
        }

        return $artistas;        
    }

}