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

    <title>Gêneros | StreamHouse</title>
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

                <a href="../dashboard/index.php">
                    Voltar
                </a>

                <a href="../../actions/logout.php"
                    class="logout">

                    Sair

                </a>

            </div>

        </div>

        <!-- TOPO -->

        <div class="top-bar">

            <h2>
                Gêneros
            </h2>

            <div class="acoes">

                <a href="cadastrar.php"
                    class="btn-cadastrar">

                    + Novo Gênero

                </a>

            </div>

        </div>

        <!-- TABELA -->

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nome</th>
                    <th>Ações</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach ($generos as $genero) { ?>

                    <tr>

                        <td>
                            <?php echo $genero['id']; ?>
                        </td>

                        <td>
                            <?php echo $genero['nome']; ?>
                        </td>

                        <td>

                            <a href="editar.php?id=<?php echo $genero['id']; ?>"
                                class="botao-editar">

                                Editar

                            </a>

                            <a href="../../actions/excluir_genero.php?id=<?php echo $genero['id']; ?>"
                                class="botao-excluir"
                                onclick="confirmarExclusao(event, this.href)">

                                Excluir

                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmarExclusao(event, url) {

            event.preventDefault();

            Swal.fire({

                title: 'Excluir gênero?',

                text: 'Essa ação não poderá ser desfeita.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#39ff14',

                cancelButtonColor: '#222',

                confirmButtonText: 'Sim, excluir',

                cancelButtonText: 'Cancelar',

                background: '#111',

                color: '#fff'

            }).then((result) => {

                if (result.isConfirmed) {

                    window.location.href = url;

                }

            });

        }
    </script>

</body>

</html>