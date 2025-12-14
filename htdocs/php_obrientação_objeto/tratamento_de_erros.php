<?php

//Criando um erro customisado 

class ExceptionCustomizada extends Exception{
    private $erro ="";

    public function __construct($erro){
        $this->erro = $erro;
    }

    public function getException(){
        echo "<div style= 'border : solid 1px #000; padding: 15px; background: Black; color: White; '>";
        echo $this->erro;
        echo "</div>";
    }
}
try{
    
    throw new ExceptionCustomizada("Teste");

    //Error (Só o php)
    //Exception (Programadores)
    //Customizados (Programadores)
    
}
catch( ExceptionCustomizada $e ){
    echo $e->getException();
}

?>