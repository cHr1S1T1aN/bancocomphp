<?php
include_once "../factory/conexao.php";

// Coleta os dados do formulário com segurança
$id    = intval($_POST["cxcod"]);
$nome  = $_POST["cxnome"];
$idade = intval($_POST["cxidade"]);
$email = $_POST["cxemail"];

// Usa prepared statement para evitar SQL injection
$stmt = mysqli_prepare($conn, "
    UPDATE tbcliente SET 
        nome = ?, 
        idade = ?, 
        email = ? 
    WHERE id = ?
");

mysqli_stmt_bind_param($stmt, "sisi", $nome, $idade, $email, $id);
$executar = mysqli_stmt_execute($stmt);

if ($executar) {
    echo "
        <script>
            alert('Cliente alterado com sucesso');
            window.location.href = '../view/cadcliente.php';
        </script>
    ";
} else {
    echo "
        <script>
            alert('Erro ao alterar o cliente: " . mysqli_error($conn) . "');
            window.location.href = '../view/cadcliente.php';
        </script>
    ";
}
?>
