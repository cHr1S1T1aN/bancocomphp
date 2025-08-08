<?php
include_once "../factory/conexao.php";

if (isset($_POST["cxpesquisa"])) {
    $nome = $_POST["cxpesquisa"];

    // Consulta segura com prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM tbcliente WHERE nome = ?");
    mysqli_stmt_bind_param($stmt, "s", $nome);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) > 0) {
        echo "<table border='1'>
                <tr>
                    <th>ID</th><th>Nome</th><th>Idade</th><th>Email</th><th>Ações</th>
                </tr>";
        while ($dados = mysqli_fetch_assoc($resultado)) {
            echo "<tr>
                    <td>{$dados['id']}</td>
                    <td>{$dados['nome']}</td>
                    <td>{$dados['idade']}</td>
                    <td>{$dados['email']}</td>
                    <td>
                        <a href='excluircliente.php?id={$dados['id']}'>Excluir</a> |
                        <a href='editarcliente.php?id={$dados['id']}'>Editar</a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "Nenhum cliente encontrado com esse nome.";
    }
} else {
    echo "Nenhum nome enviado.";
}
?>
