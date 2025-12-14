<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php 
        $meu_array = ["Banana", "Maçã","Uva", "Laranja"];
        // $meu_array[]=""; //adiciona novo indice no array
        echo ("<pre>");
        var_dump($meu_array);
        echo ("</pre>");
        echo ("<hr>");
        
        echo ("<pre>");
        sort($meu_array);
        print_r( $meu_array);
        echo ("</pre>");

        //pesquisa em array 
        //retorna true ou false 
        echo ("<hr>");
        echo in_array("Uva", $meu_array);

        //Retorna o indice do respectivo valor
        echo ("<hr>"); 
        echo array_search("Uva",$meu_array);
    ?>

<?php 
    $x = array (
        "item1"=> 1,
        "item2"=>2,
        "item3"=>3,
        "item4"=>4,
        "item5"=>5
    );

    echo "<pre>";
   while (true) {
    # code...
    echo 'lol';
   }
?>
</body>

</html>