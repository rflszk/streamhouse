<?php

session_start();

if (!isset($_SESSION['usuario'])) {

    header('Location: ../../index.php');
    exit();
}

require_once('../../model/Filme.php');

$f = new Filme();

$filmes = $f->listar();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Home | StreamHouse</title>
    <link rel="icon" type="image/png" href="../../assets/img/favicon.png">
    <link rel="stylesheet" href="../../assets/css/style.css">

    <style>
        body {

            padding: 40px;

            align-items: flex-start;

            overflow-y: auto;

        }

        .home-container {

            width: 100%;

            max-width: 1400px;

            position: relative;

            z-index: 2;

        }

        /* NAVBAR */

        .navbar {

            width: 100%;

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 50px;

            padding: 25px 35px;

            background: rgba(15, 15, 15, 0.92);

            border: 1px solid rgba(57, 255, 20, 0.15);

            border-radius: 20px;

            backdrop-filter: blur(10px);

            box-shadow:
                0 0 20px rgba(57, 255, 20, 0.08);

        }

        .navbar h1 {

            color: #39ff14;

            font-size: 32px;

            text-shadow:
                0 0 10px rgba(57, 255, 20, 0.5);

        }

        .nav-links {

            display: flex;

            gap: 15px;

        }

        .nav-links a {

            padding: 12px 22px;

            border-radius: 10px;

            background: #111;

            border: 1px solid #222;

            color: white;

            text-decoration: none;

            transition: 0.3s;

        }

        .nav-links a:hover {

            border-color: #39ff14;

            box-shadow:
                0 0 15px rgba(57, 255, 20, 0.25);

        }

        .logout {

            background: #39ff14 !important;

            color: black !important;

            font-weight: bold;

        }

        /* TITULO */

        .titulo {

            margin-bottom: 40px;

        }

        .titulo h2 {

            font-size: 40px;

            margin-bottom: 10px;

        }

        .titulo p {

            color: #888;

        }

        /* FILMES */

        .filmes-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

            gap: 25px;

        }

        .filme-card {

            background: rgba(15, 15, 15, 0.92);

            border: 1px solid rgba(57, 255, 20, 0.15);

            border-radius: 20px;

            padding: 25px;

            transition: 0.3s;

            position: relative;

            overflow: hidden;

        }

        .filme-card:hover {

            transform: translateY(-5px);

            border-color: rgba(57, 255, 20, 0.4);

            box-shadow:
                0 0 25px rgba(57, 255, 20, 0.12);

        }

        .filme-card::before {

            content: "";

            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 3px;

            background: #39ff14;

        }

        .filme-card h3 {

            color: #39ff14;

            margin-bottom: 15px;

            font-size: 28px;

        }

        .filme-info {

            margin-bottom: 10px;

            color: #ccc;

        }

        .sinopse {

            color: #888;

            margin-top: 15px;

            line-height: 1.5;

        }
    </style>

</head>

<body>

    <div class="home-container">

        <div class="navbar">

            <h1>STREAMHOUSE</h1>

            <div class="nav-links">

                <?php if ($_SESSION['usuario']['tipo'] == 1) { ?>

                    <a href="../dashboard/index.php">
                        Dashboard
                    </a>

                <?php } ?>

                <a href="../../actions/logout.php"
                    class="logout">

                    Sair

                </a>

            </div>

        </div>

        <div class="titulo">

            <h2>
                Catálogo de Filmes
            </h2>

            <p>
                Bem-vindo,
                <?php echo $_SESSION['usuario']['nome']; ?>
            </p>

        </div>

        <div class="filmes-grid">

            <?php foreach ($filmes as $filme) { ?>

                <div class="filme-card">

                    <h3>
                        <?php echo $filme['titulo']; ?>
                    </h3>

                    <div class="filme-info">

                        <strong>Gênero:</strong>
                        <?php echo $filme['genero']; ?>

                    </div>

                    <div class="filme-info">

                        <strong>Diretor:</strong>
                        <?php echo $filme['diretor']; ?>

                    </div>

                    <div class="filme-info">

                        <strong>Ano:</strong>
                        <?php echo $filme['ano_lancamento']; ?>

                    </div>

                    <div class="filme-info">

                        <strong>Duração:</strong>
                        <?php echo $filme['duracao']; ?>

                    </div>

                    <div class="filme-info">

                        <strong>Classificação:</strong>
                        <?php echo $filme['classificacao']; ?>

                    </div>

                    <div class="sinopse">

                        <?php echo $filme['sinopse']; ?>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</body>

</html>