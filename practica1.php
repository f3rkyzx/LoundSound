<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body bgcolor="brown"><h1>hola mundo</h1>
<form action="practica1.php" method="post">
<center>  
alumno:
<input type="text" name="alumno"><br><br>
ingrese sus notas: <br>
nota primera evaluacion: 
<input type="number" name="nota1"><br><br>
nota segunda evaluacion:
<input type="number" name="nota2"><br><br>
nota tercera evaluacion:
<input type="number" name="nota3"><br><br>
nota cuarta evaluacion:
<input type="number" name="nota4"><br><br>

<input type="submit" name="calcular"><br><br>

</center>  
</form>
</body>
</html>

<?php
    if($_POST){
        $alumno=$_POST["alumno"];
        $nota1=$_POST["nota1"];
        $nota2=$_POST["nota2"];
        $nota3=$_POST["nota3"];
        $nota4=$_POST["nota4"];

        $suma_total=$nota1+$nota2+$nota3+$nota4;

        $promedio=$suma_total/4;

        echo"el promedio del estudiante ".$alumno;
        echo" es de: ".$promedio;
    }
?>