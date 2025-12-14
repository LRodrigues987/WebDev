<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variávels</title>
</head>

<body>
    <?php
    $nome = "Lalalala"; //string
    $idade = 11; //int
    $peso = 40.3; //float
    $fumante = true ; //ooolean

    //Constantes 
    
    define('BD_URL', "bd_url_site");

    echo BD_URL;

    //Classes
    class Pessoa {

        private $name;
       
        
         function __construct($name){
            $this->name = $name;    

        }

        function get_name(){
            return $this->name;
        }
        
    } 
      
       


    $pessoa = new Pessoa("Xambala");
    
    ?>

    <h1>Teste de variável</h1>

    <p>O valor da variável é : <?= $pessoa->get_name() ?> <br>

    <p>O valor da variável é : <?= $idade ?><br>

    <p>O valor da variável é : <?= $peso ?><br>

    <p>O valor da variável é : <?= $fumante ?><br>


    </p>

</body>

</html>