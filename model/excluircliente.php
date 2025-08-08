<?php
include_once "../factory/conexao.php";

// Verifica se o ID foi enviado
if (isset($_GET["id"])) {
    // Converte para inteiro para evitar injeções e erros
    $codcli = intval($_GET["id"]);

    // Monta a query com número diretamente
    $excluir = "DELETE FROM tbcliente WHERE id = $codcli";

    // Executa a query
    $executar = mysqli_query($conn, $excluir);

    if ($executar) {
        echo "
            <script>
                alert('Cliente excluído com sucesso');
                window.location.href = '../view/cadcliente.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Erro ao excluir cliente: " . mysqli_error($conn) . "');
                window.location.href = '../view/cadcliente.php';
            </script>
        ";
    }
} else {
    // Caso o ID não tenha sido enviado
    echo "
        <script>
            alert('ID do cliente não fornecido!');
            window.location.href = '../view/cadcliente.php';
        </script>
    ";
}
?>
