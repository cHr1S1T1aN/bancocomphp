<?php
include_once "../factory/conexao.php";

// Verifica se foi enviado o nome
if (isset($_POST["cxpesquisa"])) {
    $nome = $_POST["cxpesquisa"];

    // Usa prepared statement para evitar SQL injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM tbcliente WHERE nome = ?");
    mysqli_stmt_bind_param($stmt, "s", $nome);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    // Verifica se encontrou algum cliente
    if ($campos = mysqli_fetch_assoc($resultado)) {
?>
        <form action="alterarcliente.php" method="POST">
            Código:<br/>
            <input type="text" name="cxcod"
                   value="<?php echo $campos['id']; ?>"><br/>

            Nome:<br/>
            <input type="text" name="cxnome"
                   value="<?php echo $campos['nome']; ?>"/> <br/>

            Idade:<br/>
            <input type="text" name="cxidade"
                   value="<?php echo $campos['idade']; ?>"> <br/>

            E-mail:<br/>
            <input type="text" name="cxemail"
                   value="<?php echo $campos['email']; ?>"><br/>

            <input type="submit" value="Alterar"/>
        </form>
<?php
    } else {
        echo "<p>Cliente não encontrado com esse nome.</p>";
    }
} else {
    echo "<p>Nome de pesquisa não fornecido.</p>";
}
?>


<a href='excluircliente.php?id=<?php echo $campos['id']; ?>'>Excluir</a>

