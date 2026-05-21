<?php

session_start();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Cadastro | StreamHouse</title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>
    <?php require_once('includes/alerta_include.php'); ?>
    <div class="login-container">

        <div class="logo">

            <h1>STREAMHOUSE</h1>

        </div>

        <form action="actions/cadastrar_usuario.php" method="POST">

            <div class="form-group">

                <label>Nome</label>

                <input type="text"
                    name="nome"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Email</label>

                <input type="email"
                    name="email"
                    class="form-control"
                    required>

            </div>

            <div class="form-group">

                <label>Senha</label>

                <input type="password"
                    name="senha"
                    class="form-control"
                    required>

            </div>

            <button type="submit"
                class="btn-login">

                CRIAR CONTA

            </button>

        </form>

        <div class="register">

            Já possui conta?

            <a href="index.php">
                Entrar
            </a>

        </div>

    </div>

    <div class="hand-shadow-left"></div>

    <div class="hand-shadow-right"></div>

</body>

</html>