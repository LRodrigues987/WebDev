<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php 
        $texto = "hello world";

        
        echo strtolower($texto . "<br>");

        echo strtoupper($texto . "<br>");

        echo ucfirst($texto .  "<br>");

        echo strlen($texto."<br>");
        echo "<br>";

        echo str_replace("hello", "olá", $texto . "<br>");

        echo substr($texto, 0, 6 ) ."..."; 

     

        
    ?>
</body>

</html>