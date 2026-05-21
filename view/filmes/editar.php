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

require_once('../../model/Filme.php');
require_once('../../model/Genero.php');

$f = new Filme();
$f->id = $_GET['id'];

$filme = $f->listarPorId();

if (count($filme) != 1) {

    header("Location: index.php");
    exit();
}

$filme = $filme[0];

$g = new Genero();

$generos = $g->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Editar Filme | StreamHouse</title>
    <link rel="icon" type="image/png" href="../../assets/img/favicon.png">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <link rel="stylesheet" href="../../assets/css/dashboard.css">

</head>

<body>

    <?php require_once('../../includes/alerta_include.php'); ?>

    <div class="dashboard-container">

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

        <div class="form-container">

            <div class="form-card">

                <div class="page-title">

                    <h2>
                        Editar Filme
                    </h2>

                    <p>
                        Atualize os dados do filme
                    </p>

                </div>

                <form action="../../actions/editar_filme.php"
                    method="POST">

                    <input type="hidden"
                        name="id"
                        value="<?php echo $filme['id']; ?>">

                    <div class="form-group">

                        <label>Título</label>

                        <input type="text"
                            name="titulo"
                            class="form-control"
                            value="<?php echo $filme['titulo']; ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Ano de Lançamento</label>

                        <input type="number"
                            name="ano_lancamento"
                            class="form-control"
                            value="<?php echo $filme['ano_lancamento']; ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Diretor</label>

                        <input type="text"
                            name="diretor"
                            class="form-control"
                            value="<?php echo $filme['diretor']; ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Duração</label>

                        <input type="text"
                            name="duracao"
                            class="form-control"
                            value="<?php echo $filme['duracao']; ?>">

                    </div>

                    <div class="form-group">

                        <label>Classificação Indicativa</label>

                        <input type="text"
                            name="classificacao"
                            class="form-control"
                            value="<?php echo $filme['classificacao']; ?>">

                    </div>

                    <div class="form-group">

                        <label>Gênero</label>

                        <select name="genero_id"
                            class="form-control"
                            required>

                            <?php foreach ($generos as $genero) { ?>

                                <option value="<?php echo $genero['id']; ?>"

                                    <?php
                                    if ($genero['id'] == $filme['genero_id']) {
                                        echo "selected";
                                    }
                                    ?>>

                                    <?php echo $genero['nome']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Sinopse</label>

                        <textarea name="sinopse"
                            class="form-control"><?php echo $filme['sinopse']; ?></textarea>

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