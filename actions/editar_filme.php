<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../index.php');
    exit();

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    require_once('../model/Filme.php');

    $f = new Filme();

    $f->id = $_POST['id'];
    $f->titulo = strip_tags($_POST['titulo']);
    $f->ano_lancamento = strip_tags($_POST['ano_lancamento']);
    $f->diretor = strip_tags($_POST['diretor']);
    $f->duracao = strip_tags($_POST['duracao']);
    $f->classificacao = strip_tags($_POST['classificacao']);
    $f->genero_id = strip_tags($_POST['genero_id']);
    $f->sinopse = strip_tags($_POST['sinopse']);

    if(

        empty($f->titulo) ||
        empty($f->ano_lancamento) ||
        empty($f->diretor)

    ){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Preencha os campos obrigatórios!"

        ];

        header('Location: ../view/filmes/index.php');
        exit();

    }

    try{

        $resultado = $f->atualizar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                "tipo" => "sucesso",
                "mensagem" => "Filme atualizado!"

            ];

        }else{

            $_SESSION['alerta'] = [

                "tipo" => "erro",
                "mensagem" => "Falha ao atualizar filme!"

            ];

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Erro ao atualizar. ".$e->getMessage()

        ];

    }

    header('Location: ../view/filmes/index.php');
    exit();

}

?>