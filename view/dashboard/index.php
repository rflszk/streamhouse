<?php

session_start();

if (!isset($_SESSION['usuario'])) {

    header("Location: ../../index.php");
    exit();
}

if ($_SESSION['usuario']['tipo'] != 1) {

    header("Location: ../home/index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="../../assets/img/favicon.png">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <link rel="stylesheet" href="../../assets/css/dashboard.css">

</head>

<body>

    <?php require_once('../../includes/alerta_include.php'); ?>

    <div class="dashboard-container">

        <!-- NAVBAR -->

        <div class="navbar">

            <h1>STREAMHOUSE</h1>

            <div class="nav-links">

                <a href="../filmes/index.php">
                    Filmes
                </a>

                <a href="../generos/index.php">
                    Gêneros
                </a>

                <a href="../usuarios/index.php">
                    Usuários
                </a>

                <a href="../../actions/logout.php"
                    class="logout">

                    Sair

                </a>

            </div>

        </div>

        <!-- TITULO -->

        <div class="welcome">

            <h2>
                Painel Administrativo
            </h2>

            <p>
                Bem-vindo,
                <?php echo $_SESSION['usuario']['nome']; ?>
            </p>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card">

                <h3>Filmes</h3>

                <p>
                    Gerencie os filmes cadastrados na plataforma.
                </p>

                <a href="../filmes/index.php">
                    Acessar
                </a>

            </div>

            <div class="card">

                <h3>Gêneros</h3>

                <p>
                    Controle os gêneros disponíveis no sistema.
                </p>

                <a href="../generos/index.php">
                    Acessar
                </a>

            </div>

            <div class="card">

                <h3>Usuários</h3>

                <p>
                    Gerencie permissões e usuários cadastrados.
                </p>

                <a href="../usuarios/index.php">
                    Acessar
                </a>

            </div>

        </div>

    </div>

</body>

</html>