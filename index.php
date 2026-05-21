<?php

session_start();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>StreamHouse</title>
<link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>

<body>

    <?php require_once('includes/alerta_include.php'); ?>
    <div class="login-container">

        <div class="logo">

            <h1>STREAMHOUSE</h1>


        </div>

        <form action="actions/login.php" method="POST">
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
                ENTRAR
            </button>
        </form>
        <div class="register">
            Não possui conta?
            <a href="cadastro.php">
                Criar conta
            </a>

        </div>

    </div>
    <div class="hand-shadow-left"></div>
    <div class="hand-shadow-right"></div>
</body>

</html>