<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body bgcolor="brown">
<form action="practica2.php" method="post">
<font color="white">
<h1>pipi sudao</h1>
Ingrese su nombre:
<input type="text" name="nombre"><br><br>
Ingrese su carrera:
<input type="text" name="carrera"><br><br>

<input type="submit" name="enviar">
</font>
</form>
</body>
</html>
<?php
    $carrera=["carrera"];

    switch($carrera){
        case 'informatica':
            echo"su carrera es informatica";
        break;
    }
