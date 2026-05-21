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

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit();
}

require_once('../../model/Genero.php');

$g = new Genero();

$g->id = $_GET['id'];

$genero = $g->listarPorId();

if (count($genero) != 1) {

    header("Location: index.php");
    exit();
}

$genero = $genero[0];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Editar Gênero | StreamHouse</title>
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
                        Editar Gênero
                    </h2>

                    <p>
                        Atualize os dados do gênero
                    </p>

                </div>

                <form action="../../actions/editar_genero.php"
                    method="POST">

                    <input type="hidden"
                        name="id"
                        value="<?php echo $genero['id']; ?>">

                    <div class="form-group">

                        <label>Nome do Gênero</label>

                        <input type="text"
                            name="nome"
                            class="form-control"
                            value="<?php echo $genero['nome']; ?>"
                            required>

                    </div>

                    <div class="botoes">

                        <button type="submit"
                            class="btn btn-salvar">

                            Salvar Alterações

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