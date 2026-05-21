<?php

session_start();

if(!isset($_SESSION['usuario'])){

    header('Location: ../index.php');
    exit();

}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    require_once('../model/Usuario.php');

    $u = new Usuario();

    $u->id = $_POST['id'];
    $u->nome = strip_tags($_POST['nome']);
    $u->email = strip_tags($_POST['email']);
    $u->senha = strip_tags($_POST['senha']);
    $u->tipo = strip_tags($_POST['tipo']);

    if(

        empty($u->nome) ||
        empty($u->email) ||
        empty($u->senha)

    ){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Preencha todos os campos!"

        ];

        header('Location: ../view/usuarios/index.php');
        exit();

    }

    try{

        $resultado = $u->atualizar();

        if($resultado == 1){

            $_SESSION['alerta'] = [

                "tipo" => "sucesso",
                "mensagem" => "Usuário atualizado!"

            ];

        }else{

            $_SESSION['alerta'] = [

                "tipo" => "erro",
                "mensagem" => "Falha ao atualizar usuário!"

            ];

        }

    }catch(Exception $e){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Erro ao atualizar. ".$e->getMessage()

        ];

    }

    header('Location: ../view/usuarios/index.php');
    exit();

}

?>