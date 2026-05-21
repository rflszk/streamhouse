<?php

session_start();

session_destroy();

session_start();

$_SESSION['alerta'] = [

    "tipo" => "sucesso",
    "mensagem" => "Sessão encerrada com sucesso!",
    "temporario" => true

];

header('Location: ../index.php');

exit();

?>