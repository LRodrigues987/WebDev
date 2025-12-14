<?php 

class Pessoa{

    //construtor
    function __construct($nome){
        echo "objeto iniciado";

        $this->nome = $nome;
    }

    function __get($atributo){
        return $this->$atributo;
    }

    function correr(){
        return  $this->nome ." correu";
    }

    //destrutor

    function __destruct(){
        echo "Objeto removido";
    }
    
}

$pessoa = new Pessoa("lala");

echo('<HR>');
echo $pessoa->__get("nome");
echo "<br>" .$pessoa->correr();
echo "<br>";

unset($pessoa);

?>