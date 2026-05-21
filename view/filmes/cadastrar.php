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

require_once('../../model/Genero.php');

$g = new Genero();

$generos = $g->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Cadastrar Filme | StreamHouse</title>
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
                        Cadastrar Filme
                    </h2>

                    <p>
                        Preencha os dados do filme
                    </p>

                </div>

                <form action="../../actions/cadastrar_filme.php"
                    method="POST">

                    <div class="form-group">

                        <label>Título</label>

                        <input type="text"
                            name="titulo"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Ano de Lançamento</label>

                        <input type="number"
                            name="ano_lancamento"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Diretor</label>

                        <input type="text"
                            name="diretor"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Duração</label>

                        <input type="text"
                            name="duracao"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Classificação Indicativa</label>

                        <input type="text"
                            name="classificacao"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Gênero</label>

                        <select name="genero_id"
                            class="form-control"
                            required>

                            <option value="">
                                Selecione um gênero
                            </option>

                            <?php foreach ($generos as $genero) { ?>

                                <option value="<?php echo $genero['id']; ?>">

                                    <?php echo $genero['nome']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Sinopse</label>

                        <textarea name="sinopse"
                            class="form-control"></textarea>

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