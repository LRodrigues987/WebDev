<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php 
    $numero = 2200313.4;
    
    echo ceil($numero);// arredonda para cima 
    echo "<br>";
    
    echo floor($numero);// arredonda para baixo  
     echo "<br>";

    echo rand(1, 20);//gera valor aleatório máximo  
    echo "<br>".  getrandmax();//mostra o range maximo do rand
?>
</body>

</html>