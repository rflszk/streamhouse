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

    <title>Cadastrar Usuário | StreamHouse</title>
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
                        Cadastrar Usuário
                    </h2>

                    <p>
                        Preencha os dados do usuário
                    </p>

                </div>

                <form action="../../actions/cadastrar_usuario.php"
                    method="POST">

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

                    <div class="form-group">

                        <label>Tipo</label>

                        <select name="tipo"
                            class="form-control"
                            required>

                            <option value="0">
                                Usuário
                            </option>

                            <option value="1">
                                Administrador
                            </option>

                        </select>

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