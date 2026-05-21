<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    session_start();

    if(!isset($_SESSION['usuario'])){

        header('Location: ../index.php');
        exit();

    }

    require_once('../model/Genero.php');

    $g = new Genero();

    $g->nome = strip_tags($_POST['nome']);

    if(empty($g->nome)){

        $_SESSION['alerta'] = [

            'tipo' => 'erro',
            'mensagem' => 'Preencha o nome do gênero!'

        ];

        header('Location: ../views/generos/cadastrar.php');
        exit();

    }

    try{

        $resultado = $g->cadastrar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                'tipo' => 'sucesso',
                'mensagem' => 'Gênero cadastrado com sucesso!'

            ];

            header('Location: ../view/generos/index.php');
            exit();

        }else{

            $_SESSION['alerta'] = [

                'tipo' => 'erro',
                'mensagem' => 'Falha ao cadastrar gênero!'

            ];

            header('Location: ../view/generos/cadastrar.php');
            exit();

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            'tipo' => 'erro',
            'mensagem' => 'Erro ao cadastrar. '.$e->getMessage()

        ];

        header('Location: ../view/generos/cadastrar.php');
        exit();

    }

}else{

    echo 'Essa página só pode ser carregada por POST!';

}

?>