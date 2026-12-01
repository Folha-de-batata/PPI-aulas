<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soma</title>
</head>
<body>

<form action="8.php" method="GET">
    <label for="numeros">números</label>
    <input name="numeros" type="text">
    <input type="submit" value="Somar">
</form>
    <?php
        if(isset($_GET ["numeros"])){
            $num = explode(" ", $_GET["numeros"]);
            $soma = 0;
            for($i = 0; $i < count($num); $i++){
                $soma = $soma + floatval($num[$i]);
            }
            echo $soma; 
        }
       
    ?>
</body>
</html>
