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

require_once('../../model/Usuario.php');

$u = new Usuario();

$u->id = $_GET['id'];

$usuario = $u->listarPorId();

if (count($usuario) != 1) {

    header("Location: index.php");
    exit();
}

$usuario = $usuario[0];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Editar Usuário | StreamHouse</title>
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
                        Editar Usuário
                    </h2>

                    <p>
                        Atualize os dados do usuário
                    </p>

                </div>

                <form action="../../actions/editar_usuario.php"
                    method="POST">

                    <input type="hidden"
                        name="id"
                        value="<?php echo $usuario['id']; ?>">

                    <div class="form-group">

                        <label>Nome</label>

                        <input type="text"
                            name="nome"
                            class="form-control"
                            value="<?php echo $usuario['nome']; ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo $usuario['email']; ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Senha</label>

                        <input type="text"
                            name="senha"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Tipo</label>

                        <select name="tipo"
                            class="form-control"
                            required>

                            <option value="0"

                                <?php
                                if ($usuario['tipo'] == 0) {
                                    echo "selected";
                                }
                                ?>>

                                Usuário

                            </option>

                            <option value="1"

                                <?php
                                if ($usuario['tipo'] == 1) {
                                    echo "selected";
                                }
                                ?>>

                                Administrador

                            </option>

                        </select>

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