<?php

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    require_once('../model/Usuario.php');

    $u = new Usuario();

    $u->nome = strip_tags($_POST['nome']);
    $u->email = strip_tags($_POST['email']);
    $u->senha = strip_tags($_POST['senha']);

    if(isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] == 1 && isset($_POST['tipo'])){

        $u->tipo = strip_tags($_POST['tipo']);

    }else{

        $u->tipo = 0;

    }

    if(

        empty($u->nome) ||
        empty($u->email) ||
        empty($u->senha) ||
        !filter_var($u->email, FILTER_VALIDATE_EMAIL)

    ){

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Os campos nome, e-mail e senha são obrigatórios."

        ];

        if(isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] == 1){

            header('Location: ../view/usuarios/cadastrar.php');

        }else{

            header('Location: ../cadastro.php');

        }

        exit();

    }

    $resultado = $u->cadastrar();

    if($resultado == 1){

        $_SESSION['alerta'] = [

            "tipo" => "sucesso",
            "mensagem" => "Usuário cadastrado com sucesso!"

        ];

        if(isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] == 1){

            header('Location: ../view/usuarios/index.php');

        }else{

            header('Location: ../index.php');

        }

        exit();

    }else{

        $_SESSION['alerta'] = [

            "tipo" => "erro",
            "mensagem" => "Falha ao cadastrar usuário."

        ];

        if(isset($_SESSION['usuario']) && $_SESSION['usuario']['tipo'] == 1){

            header('Location: ../view/usuarios/cadastrar.php');

        }else{

            header('Location: ../cadastro.php');

        }

        exit();

    }

}else{

    echo 'Essa página só pode ser carregada por POST!';

}

?>