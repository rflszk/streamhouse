<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../index.php');
    exit();

}

if(isset($_GET['id'])){

    require_once('../model/Genero.php');

    $g = new Genero();

    $g->id = $_GET['id'];

    try{

        $resultado = $g->apagar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                "tipo" => "sucesso",
                "mensagem" => "Gênero removido com sucesso!"

            ];

        }else{

            $_SESSION['alerta'] = [

                "tipo" => "erro",
                "mensagem" => "Falha ao remover gênero!"

            ];

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Erro ao remover. ".$e->getMessage()

        ];

    }

    header('Location: ../view/generos/index.php');
    exit();

}else{

    echo "O id precisa constar na URL";

}

?>