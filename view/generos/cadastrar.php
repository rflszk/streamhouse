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

    <title>Cadastrar Gênero | StreamHouse</title>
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

                <a href="index.php">
                    Voltar
                </a>

                <a href="../../actions/logout.php"
                    class="logout">

                    Sair

                </a>

            </div>

        </div>

        <!-- FORM -->

        <div class="form-container">

            <div class="form-card">

                <div class="page-title">

                    <h2>
                        Cadastrar Gênero
                    </h2>

                    <p>
                        Preencha os dados do gênero
                    </p>

                </div>

                <form action="../../actions/cadastrar_genero.php"
                    method="POST">

                    <div class="form-group">

                        <label>Nome do Gênero</label>

                        <input type="text"
                            name="nome"
                            class="form-control"
                            required>

                    </div>

                    <div class="botoes">

                        <button type="submit"
                            class="btn btn-salvar">

                            Cadastrar

                        </button>

                        <a href="index.php"
                            class="btn btn-voltar">

                            Cancelar

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>