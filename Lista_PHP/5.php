<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aleatório</title>
</head>
<body>
  
<form action="5.php" method="POST">
      <label for="min">Minimo</label>
      <input name="min" type="number">

      <label for="max">Maximo</label>
      <input name="max"type="number">

      <button type="submit">Sorteio</button>
</form>

<?php
$min = (int) $_POST["min"];
$max = (int) $_POST["max"];
if ($min < $max){
$random = random_int($min,$max);
echo $random;
} else if($min > $max){
    echo "número máximo não pode ser menor que o mínimo";
}   
?>
</body>
</html>
