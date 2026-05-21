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

require_once('../../model/Usuario.php');

$u = new Usuario();

$usuarios = $u->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Usuários | StreamHouse</title>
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

                <a href="../dashboard/index.php">
                    Voltar
                </a>

                <a href="../../actions/logout.php"
                    class="logout">

                    Sair

                </a>

            </div>

        </div>

        <div class="top-bar">

            <h2>
                Usuários
            </h2>

            <div class="acoes">

                <a href="cadastrar.php"
                    class="btn-cadastrar">

                    + Novo Usuário

                </a>

            </div>

        </div>

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Data Cadastro</th>
                    <th>Ações</th>

                </tr>

            </thead>

            <tbody>

                <?php foreach ($usuarios as $usuario) { ?>

                    <tr>

                        <td>
                            <?php echo $usuario['id']; ?>
                        </td>

                        <td>
                            <?php echo $usuario['nome']; ?>
                        </td>

                        <td>
                            <?php echo $usuario['email']; ?>
                        </td>

                        <td>
                            <?php echo $usuario['tipo'] == 1 ? "Administrador" : "Usuário"; ?>
                        </td>

                        <td>
                            <?php echo $usuario['data_cadastro']; ?>
                        </td>

                        <td>

                            <a href="editar.php?id=<?php echo $usuario['id']; ?>"
                                class="botao-editar">

                                Editar

                            </a>

                            <a href="../../actions/excluir_usuario.php?id=<?php echo $usuario['id']; ?>"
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

                title: 'Excluir usuário?',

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