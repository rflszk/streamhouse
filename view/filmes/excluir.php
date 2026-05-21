<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header("Location: ../index.php");
    exit();

}

if($_SESSION['usuario']['tipo'] != 1){

    header("Location: ../view/home/index.php");
    exit();

}

if(isset($_GET['id'])){

    require_once('../model/Filme.php');

    $f = new Filme();

    $f->id = $_GET['id'];

    try{

        $resultado = $f->apagar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                "tipo" => "sucesso",
                "mensagem" => "Filme removido com sucesso!"

            ];

        }else{

            $_SESSION['alerta'] = [

                "tipo" => "erro",
                "mensagem" => "Falha ao remover filme."

            ];

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Erro ao remover. ".$e->getMessage()

        ];

    }

    header("Location: ../view/filmes/index.php");
    exit();

}else{

    echo "O ID precisa constar na URL.";

}

?>