<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    session_start();

    if(!isset($_SESSION['usuario'])){

        header('Location: ../index.php');
        exit();

    }

    require_once('../model/Filme.php');

    $f = new Filme();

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
        empty($f->diretor) ||
        empty($f->genero_id)

    ){

        $_SESSION['alerta'] = [

            'tipo' => 'erro',
            'mensagem' => 'Preencha todos os campos obrigatórios!'

        ];

        header('Location: ../view/filmes/cadastrar.php');
        exit();

    }

    try{

        $resultado = $f->cadastrar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                'tipo' => 'sucesso',
                'mensagem' => 'Filme cadastrado com sucesso!'

            ];

            header('Location: ../view/filmes/index.php');
            exit();

        }else{

            $_SESSION['alerta'] = [

                'tipo' => 'erro',
                'mensagem' => 'Falha ao cadastrar filme!'

            ];

            header('Location: ../view/filmes/cadastrar.php');
            exit();

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            'tipo' => 'erro',
            'mensagem' => 'Erro ao cadastrar. '.$e->getMessage()

        ];

        header('Location: ../view/filmes/cadastrar.php');
        exit();

    }

}else{

    echo 'Essa página só pode ser carregada por POST!';

}

?>