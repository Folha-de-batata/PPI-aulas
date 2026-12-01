<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserir</title>
</head>
<body>
    <form action="15.php" method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" required>

        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

<?php
$conexao = new mysqli("localhost", "root", "", "cadastro");
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$sql = "INSERT INTO usuarios (nome, email, telefone)
        VALUES (?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $telefone);
if ($stmt->execute()) {
    echo "Usuário cadastrado com sucesso!";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}
$stmt->close();
$conexao->close();
?>

</body>
</html>
