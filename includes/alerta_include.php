<?php
// Exibir o sweetalert apenas quando houver dados na SESSION['alerta']:
if (isset($_SESSION['alerta'])) {
?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Verificar se é erro ou sucesso:
        <?php if ($_SESSION['alerta']['tipo'] == "erro") {
            echo "Swal.fire({";
            echo "title: 'Erro!',";
            echo "text: '" . $_SESSION['alerta']['mensagem'] . "',";
            echo "icon: 'error',";
            if(array_key_exists('temporario', $_SESSION['alerta'])){
                echo "showConfirmButton: false,";
                echo "timer: 1500";
            }
            echo "});";
        } ?>
        <?php if ($_SESSION['alerta']['tipo'] == "sucesso") {
            echo "Swal.fire({";
            echo "title: 'Sucesso!',";
            echo "text: '" . $_SESSION['alerta']['mensagem'] . "',";
            echo "icon: 'success',";
            if(array_key_exists('temporario', $_SESSION['alerta'])){
                echo "showConfirmButton: false,";
                echo "timer: 1500";
            }
            echo "});";
        } ?>
    </script>
<?php
    // Apagar a sessão de mensagem:
    unset($_SESSION['alerta']);
}

?>