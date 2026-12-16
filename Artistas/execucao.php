<?php

//require_once("utilidade/Conexao.php");

/*
$conexao = Conexao::getConexao();
print_r($conexao);
exit;*/


require_once("modelo/Artista.php");
require_once("dao/ArtistaDAO.php");

$artistaDAO = new ArtistaDAO();

do {
    echo "\n\n############## CADASTRO DE ARTISTAS ##############\n";
    echo "1- Inserir Ator\n";
    echo "2- Inserir Cantor\n";
    echo "3- Inserir Dublador\n";
    echo "4- Listar\n";
    echo "5- Buscar\n";
    echo "6- Excluir\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");

    switch($opcao) {
        case 1:
            //Inserir
            $ator = new Ator();
            $ator->setNome(readline("Informe o nome da(o) atriz(o): \n"));
            $ator->setAnosCarreira((int)readline("Informe os anos de carreira da(o) atriz(o):\n "));
            $ator->setNacionalidade(readline("Informe a nacionalidade da(o) atriz(o):\n "));
            $ator->setAtuacao(readline("Informe um filme/série que o atriz(o) já atuou: \n"));
            $ator->setOscar(readline("Informe quantos oscars ela(e) possui: \n"));

            $artistaDAO->inserir($ator);            
            break;

            case 2:
            $cantor = new Cantor();
            $cantor->setNome(readline("Informe o nome artístico da(o) cantora(o): \n"));
            $cantor->setAnosCarreira((int)readline("Informe os anos de carreira da(o) cantora(o): \n"));
            $cantor->setNacionalidade(readline("Informe a nacionalidade da(o) cantora(o): \n"));
            $cantor->setGeneroMusical(readline("Informe o gênero musical: \n"));
           // $cantor->setAlbum(readline("Informe quantos album foram lacados: \n"));
           

            $artistaDAO->inserir($cantor);

            break;

            case 3:

            $dublador = new Dublador();
            $dublador->setNome(readline("Informe o nome da(o) dubladora(o): \n"));
            $dublador->setAnosCarreira((int)readline("Informe os anos de carreira da(o) dubladora(o): \n"));
            $dublador->setNacionalidade(readline("Informe a nacionalidade da(o) dubladora(o): \n"));
            $dublador->setAtuacao(readline("Informe um filme/série que a(o) dubladora(o) fez uma dublagem: \n"));
           

            $artistaDAO->inserir($dublador);

            break;



        case 4:
            //Listar
            $artistas = $artistaDAO->listar();
            foreach($artistas as $a) {
                echo $a . "\n";
            }
            
            break;

        case 5:
            //Buscar
            // Le o ID do artista para buscar
            $id = readline("Informe o ID do artista: ");

            //Busca o artista no banco de dados pelo ID (DAO)
            $artista = $artistaDAO->buscarPorId($id);

            if($artista != null)
                //mostra os dados do artista
                echo $artista . "\n";
            else
                //ou mostra a mensagem que nenhum artista foi encontrado
                echo "Artista não encontrado!\n"; 

            break;

        case 6:
            //Le o ID do artista para ser excluido
            $id = readline("Informe o ID do artista: ");

            //Valida se o artista existe (chama o buscar do DAO)
            //  termina, se o artista não existe
            $artista = $artistaDAO->buscarPorId($id);
            if($artista != null) {
                //exclui o artista do banco de dados (chama o DAO)
                $artistaDAO->excluir($id);

                echo "Artista excluído com sucesso!\n";
            
            } else
                echo "Artista não encontrado!\n"; 

            break;

        case 0:
            echo "Obrigada(o) por usar o CADASTRO DE ARTISTAS! \nTchau!\n";
            break;

        default:
            echo "Opção inválida!\n";

    }


} while($opcao != 0);
