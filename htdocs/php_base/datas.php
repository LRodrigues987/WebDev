<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<?php 
    //recuperando data do sistema
    echo date("d/m/Y H:i");
    echo "<br>";

    echo date_default_timezone_get();
    echo "<br>";

    date_default_timezone_set("America/Sao_Paulo");
    echo date("d/m/Y H:i");
    echo "<br>";

    //descobrindo diferença de tempo 

    $data_inicial = date("Y-m-d") ;
    $data_final = "2024-10-20" ;

    $time_inicial = strtotime($data_inicial);
    $time_final = strtotime($data_final);
    
    $diferenca_time =  $time_final - $time_inicial;

    echo ($diferenca_time);

    //converção de segundos 
    $segundos_em_um_dia = 24*60*60;
    $diferença = $diferenca_time / $segundos_em_um_dia;

    echo ("<br>");
    echo ("Existem $diferença dias entrem uma data e outra");
    
?>

<body>

</body>

</html>