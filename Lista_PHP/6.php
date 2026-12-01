<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Par ou Impar</title>
</head>
<body>
        <form action="6.php" method="POST">
         <label for="numero">Número</label>
        <input name="numero" type="number">
        <button type="submit">Verficar</button>
    </form>
<?php
error_reporting(0);
ini_set('display_errors', 0);
$Numero = (int) $_POST["numero"];
$checar = $Numero % 2;
if ($checar == 0){
    echo "É par";
} else {
    echo "É impar"}
?>
</body>
</html>
