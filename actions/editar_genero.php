<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../index.php');
    exit();

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    require_once('../model/Genero.php');

    $g = new Genero();

    $g->id = $_POST['id'];
    $g->nome = strip_tags($_POST['nome']);

    if(empty($g->nome)){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Preencha o nome do gênero!"

        ];

        header('Location: ../view/generos/index.php');
        exit();

    }

    try{

        $resultado = $g->atualizar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                "tipo" => "sucesso",
                "mensagem" => "Gênero atualizado!"

            ];

        }else{

            $_SESSION['alerta'] = [

                "tipo" => "erro",
                "mensagem" => "Falha ao atualizar gênero!"

            ];

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Erro ao atualizar. ".$e->getMessage()

        ];

    }

    header('Location: ../view/generos/index.php');
    exit();

}

?>