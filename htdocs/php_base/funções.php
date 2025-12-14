<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php 
        //Pequenos sub programas 
        //verbo no infinitivo e um substantivo 

        
        function nomeDaFunção($parametros){//função void 
            echo $parametros;
        }

        nomeDaFunção("lalalalala");

        function darBoasvindas(){ //com retorno   
           return  1+1;
        }
        
        echo darBoasvindas();
    ?>
</body>

</html>