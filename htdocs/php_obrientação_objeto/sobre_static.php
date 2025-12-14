<?php 

//métodos estáticos podem ser chamados sem que haja a instancia do objeto, 

class Exemplo{
    
    public static $atributo1 = "Atributo estático";
    public $atributo2 = "Atributo normal";


    public static function mostrarAtributo(){
        echo "Esse é um método estático";
        }
    public function mostarAtributoNormal(){
        echo "esse é um método normal";
    }
}   

    echo Exemplo::$atributo1;
    echo "<Br>";

    Exemplo::mostrarAtributo();
?>