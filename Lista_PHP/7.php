<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <form action="7.php" method="POST">
         <label for="numero">Número</label>
        <input name="numero" type="number">
        <button type="submit">Tabuada</button>
    </form>
<?php
error_reporting(0);
ini_set('display_errors', 0);
if (isset($_POST["numero"])) {
$Numero = (int) $_POST["numero"];
$tabuada = [];
echo "tabuada do número " . $Numero . "<br>";
for ($i = 0; $i <= 10; $i++){
    $tabuada[$i] = $Numero * $i;
    echo $tabuada[$i] . "<br>";
}
}   
?>
</body>
</html>
