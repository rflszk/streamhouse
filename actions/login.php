<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = strip_tags($_POST['email']);
    $senha = strip_tags($_POST['senha']);

    if(empty($email) || empty($senha)){

        echo "Os campos devem ser preenchidos";
        exit();

    }

    require_once('../model/Usuario.php');

    $u = new Usuario();

    $u->email = $email;
    $u->senha = $senha;

    $resultado = $u->logar();

    if(count($resultado) == 1){

        session_start();

        $_SESSION['usuario'] = $resultado[0];

        if($resultado[0]['tipo'] == 1){

            header('Location: ../view/dashboard/index.php');
            exit();

        }else{

            header('Location: ../view/home/index.php');
            exit();

        }

    }else{

        session_start();

        $_SESSION['alerta'] = [
            "tipo" => "erro",
            "mensagem" => "Usuário ou senha inválidos."
        ];

        header('Location: ../index.php');
        exit();

    }

}else{

    echo "A página deve ser carregada por POST";

}

?>