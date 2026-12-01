<?php
$conexao = new mysqli("localhost", "root", "", "cadastro");
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}
$sql = "SELECT * FROM usuarios";
$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dados tabela</title>
</head>
<body>
    <h1>Usuários cadastrados</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
        </tr>
        <?php
        if ($resultado->num_rows > 0) {
            while ($usuario = $resultado->fetch_assoc()) {
        ?>
                <tr>
                    <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['telefone']); ?></td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='4'>Nenhum usuário cadastrado.</td></tr>";
        }
        ?>
    </table>
<?php
$conexao->close();
?>
</body>
</html>
