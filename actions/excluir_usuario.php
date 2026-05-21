<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../index.php');
    exit();

}

if(isset($_GET['id'])){

    require_once('../model/Usuario.php');

    $u = new Usuario();

    $u->id = $_GET['id'];

    try{

        $resultado = $u->apagar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                "tipo" => "sucesso",
                "mensagem" => "Usuário removido com sucesso!"

            ];

        }else{

            $_SESSION['alerta'] = [

                "tipo" => "erro",
                "mensagem" => "Falha ao remover usuário!"

            ];

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Erro ao remover. ".$e->getMessage()

        ];

    }

    header('Location: ../view/usuarios/index.php');
    exit();

}else{

    echo "O id precisa constar na URL";

}

?>